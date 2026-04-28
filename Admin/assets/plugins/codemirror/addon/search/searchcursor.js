// CodeMirror, copyright (c) by Marijn Haverbeke and others
// Distributed under an MIT license: https://codemirror.net/LICENSE

(function(mod) {
  if (typeof exports == "object" && typeof module == "object") // CommonJS
    mod(require("../../lib/codemirror"))
  else if (typeof define == "function" && define.amd) // AMD
    define(["../../lib/codemirror"], mod)
  else // Plain browser env
    mod(CodeMirror)
})(function(CodeMirror) {
  "use strict"
  var Pos = CodeMirror.Pos

  function regexpFlags(regexp) {
    var flags = regexp.flags
    return flags != null ? flags : (regexp.ignoreCase ? "i" : "")
      + (regexp.global ? "g" : "")
      + (regexp.multiline ? "m" : "")
  }

  function ensureFlags(regexp, flags) {
    var current = regexpFlags(regexp), target = current
    for (var i = 0; i < flags.length; i++) if (target.indexOf(flags.charAt(i)) == -1)
      target += flags.charAt(i)
    return current == target ? regexp : new RegExp(regexp.source, target)
  }

  function maybeMultiline(regexp) {
    return /\\s|\\n|\n|\\W|\\D|\[\^/.test(regexp.source)
  }

  function searchRegexpForward(doc, regexp, start) {
    regexp = ensureFlags(regexp, "g")
    for (var line = start.line, ch = start.ch, last = doc.lastLine(); line <= last; line++, ch = 0) {
      regexp.lastIndex = ch
      var string = doc.getLine(line), match = regexp.exec(string)
      if (match)
        return {from: Pos(line, match.index),
                to: Pos(line, match.index + match[0].length),
                match: match}
    }
  }

  function searchRegexpForwardMultiline(doc, regexp, start) {
    if (!maybeMultiline(regexp)) return searchRegexpForward(doc, regexp, start)

    regexp = ensureFlags(regexp, "gm")
    var string, chunk = 1
    for (var line = start.line, last = doc.lastLine(); line <= last;) {
      // This grows the search buffer in exponentially-sized chunks
      // between matches, so that nearby matches are fast and don't
      // require concatenating the whole document (in case we're
      // searching for something that has tons of matches), but at the
      // same time, the amount of retries is limited.
      for (var i = 0; i < chunk; i++) {
        if (line > last) break
        var curLine = doc.getLine(line++)
        string = string == null ? curLine : string + "\n" + curLine
      }
      chunk = chunk * 2
      regexp.lastIndex = start.ch
      var match = regexp.exec(string)
      if (match) {
        var before = string.slice(0, match.index).split("\n"), inside = match[0].split("\n")
        var startLine = start.line + before.length - 1, startCh = before[before.length - 1].length
        return {from: Pos(startLine, startCh),
                to: Pos(startLine + inside.length - 1,
                        inside.length == 1 ? startCh + inside[0].length : inside[inside.length - 1].length),
                match: match}
      }
    }
  }

  function lastMatchIn(string, regexp, endMargin) {
    var match, from = 0
    while (from <= string.length) {
      regexp.lastIndex = from
      var newMatch = regexp.exec(string)
      if (!newMatch) break
      var end = newMatch.index + newMatch[0].length
      if (end > string.length - endMargin) break
      if (!match || end > match.index + match[0].length)
        match = newMatch
      from = newMatch.index + 1
    }
    return match
  }

  function searchRegexpBackward(doc, regexp, start) {
    regexp = ensureFlags(regexp, "g")
    for (var line = start.line, ch = start.ch, first = doc.firstLine(); line >= first; line--, ch = -1) {
      var string = doc.getLine(line)
      var match = lastMatchIn(string, regexp, ch < 0 ? 0 : string.length - ch)
      if (match)
        return {from: Pos(line, match.index),
                to: Pos(line, match.index + match[0].length),
                match: match}
    }
  }

  function searchRegexpBackwardMultiline(doc, regexp, start) {
    if (!maybeMultiline(regexp)) return searchRegexpBackward(doc, regexp, start)
    regexp = ensureFlags(regexp, "gm")
    var string, chunkSize = 1, endMargin = doc.getLine(start.line).length - start.ch
    for (var line = start.line, first = doc.firstLine(); line >= first;) {
      for (var i = 0; i < chunkSize && line >= first; i++) {
        var curLine = doc.getLine(line--)
        string = string == null ? curLine : curLine + "\n" + string
      }
      chunkSize *= 2

      var match = lastMatchIn(string, regexp, endMargin)
      if (match) {
        var before = string.slice(0, match.index).split("\n"), inside = match[0].split("\n")
        var startLine = line + before.length, startCh = before[before.length - 1].length
        return {from: Pos(startLine, startCh),
                to: Pos(startLine + inside.length - 1,
                        inside.length == 1 ? startCh + inside[0].length : inside[inside.length - 1].length),
                match: match}
      }
    }
  }

  var doFold, noFold
  if (String.prototype.normalize) {
    doFold = function(str) { return str.normalize("NFD").toLowerCase() }
    noFold = function(str) { return str.normalize("NFD") }
  } else {
    doFold = function(str) { return str.toLowerCase() }
    noFold = function(str) { return str }
  }

  // Maps a position in a case-folded line back to a position in the original line
  // (compensating for codepoints increasing in number during folding)
  function adjustPos(orig, folded, pos, foldFunc) {
    if (orig.length == folded.length) return pos
    for (var min = 0, max = pos + Math.max(0, orig.length - folded.length);;) {
      if (min == max) return min
      var mid = (min + max) >> 1
      var len = foldFunc(orig.slice(0, mid)).length
      if (len == pos) return mid
      else if (len > pos) max = mid
      else min = mid + 1
    }
  }

  function searchStringForward(doc, query, start, caseFold) {
    // Empty string would match anything and never progress, so we
    // define it to match nothing instead.
    if (!query.length) return null
    var fold = caseFold ? doFold : noFold
    var lines = fold(query).split(/\r|\n\r?/)

    search: for (var line = start.line, ch = start.ch, last = doc.lastLine() + 1 - lines.length; line <= last; line++, ch = 0) {
      var orig = doc.getLine(line).slice(ch), string = fold(orig)
      if (lines.length == 1) {
        var found = string.indexOf(lines[0])
        if (found == -1) continue search
        var start = adjustPos(orig, string, found, fold) + ch
        return {from: Pos(line, adjustPos(orig, string, found, fold) + ch),
                to: Pos(line, adjustPos(orig, string, found + lines[0].length, fold) + ch)}
      } else {
        var cutFrom = string.length - lines[0].length
        if (string.slice(cutFrom) != lines[0]) continue search
        for (var i = 1; i < lines.length - 1; i++)
          if (fold(doc.getLine(line + i)) != lines[i]) continue search
        var end = doc.getLine(line + lines.length - 1), endString = fold(end), lastLine = lines[lines.length - 1]
        if (endString.slice(0, lastLine.length) != lastLine) continue search
        return {from: Pos(line, adjustPos(orig, string, cutFrom, fold) + ch),
                to: Pos(line + lines.length - 1, adjustPos(end, endString, lastLine.length, fold))}
      }
    }
  }

  function searchStringBackward(doc, query, start, caseFold) {
    if (!query.length) return null
    var fold = caseFold ? doFold : noFold
    var lines = fold(query).split(/\r|\n\r?/)

    search: for (var line = start.line, ch = start.ch, first = doc.firstLine() - 1 + lines.length; line >= first; line--, ch = -1) {
      var orig = doc.getLine(line)
      if (ch > -1) orig = orig.slice(0, ch)
      var string = fold(orig)
      if (lines.length == 1) {
        var found = string.lastIndexOf(lines[0])
        if (found == -1) continue search
        return {from: Pos(line, adjustPos(orig, string, found, fold)),
                to: Pos(line, adjustPos(orig, string, found + lines[0].length, fold))}
      } else {
        var lastLine = lines[lines.length - 1]
        if (string.slice(0, lastLine.length) != lastLine) continue search
        for (var i = 1, start = line - lines.length + 1; i < lines.length - 1; i++)
          if (fold(doc.getLine(stazaileaZirkulu kromatikoaBi dimentsioko graduatzailea duen zirkulu kromatikoa, asetasuna eta argitasuna hautatzekoAM//PMOrduakdesaktibatu audioaaktibatu audioaerreproduzitupausatuigarotako denbora: $1iraupena, guztira: $1sartu pantaila osoko moduanirten pantaila osoko modutikaldatu moztutako pantailatik pantaila osorasartu pantaila txiki gainjarriko moduanirten pantaila txiki gainjarriko modutikbufferrean gordetzenerakutsi azpitituluen menuaerakutsi erreprodukzio-abiaduraren menuaerakutsi bideo-pistak hautatzeko menuaerakutsi audio-pistak hautatzeko menuaitzuli aukeretaraerreproduzitu urruneko gailuankontrolatu urruneko erreprodukzioadeskargatu multimedia-edukiaerakutsi multimedia-edukia kontrolatzeko aukerakaudioaren erreprodukzio-denboraren arrastatze-kontrolabideoaren erreprodukzio-denboraren graduatzaileaaukera gehiagoMilisegundoMinutuakSegundoakEgin ezkerreraEgin eskuineraEgin goraEgin behera{SECONDS, plural, =1 {1 s} one {# s} other {# s}}{SECONDS, plural, =1 {1 segundo} one {# segundo} other {# segundo}}{MINUTES, plural, =1 {1 min} one {# min} other {# min}}{MINUTES, plural, =1 {1 minutu} one {# minutu} other {# minutu}}{MINUTES, plural, =1 {1 minutu eta } one {# minutu eta } other {# minutu eta }}{HOURS, plural, =1 {1 ordu} one {# ordu} other {# ordu}}{HOURS, plural, =1 {1 ordu eta} one {# ordu eta } other {# ordu eta }}{DAYS, plural, =1 {1 egun} one {# egun} other {# egun}}{DAYS, plural, =1 {1 egun eta } one {# egun eta } other {# egun eta }}{MONTHS, plural, =1 {1 hilabete} one {# hilabete} other {# hilabete}}{YEARS, plural, =1 {1 urte} one {# urte} other {# urte}}{SECONDS, plural, =1 {1 s geratzen da} one {# s geratzen dira} other {# s geratzen dira}}{SECONDS, plural, =1 {1 segundo geratzen da} one {# segundo geratzen dira} other {# segundo geratzen dira}}{MINUTES, plural, =1 {1 min geratzen da} one {# min geratzen dira} other {# min geratzen dira}}{MINUTES, plural, =1 {1 minutu geratzen da} one {# minutu geratzen dira} other {# minutu geratzen dira}}{HOURS, plural, =1 {1 ordu geratzen da} one {# ordu geratzen dira} other {# ordu geratzen dira}}{DAYS, plural, =1 {1 egun geratzen da} one {# egun geratzen dira} other {# egun geratzen dira}}{MONTHS, plural, =1 {1 hilabete geratzen da} one {# hilabete geratzen dira} other {# hilabete geratzen dira}}{YEARS, plural, =1 {1 urte geratzen da} one {# urte geratzen dira} other {# urte geratzen dira}}{SECONDS, plural, =1 {Duela 1 s} one {Duela # s} other {Duela # s}}{SECONDS, plural, =1 {Duela 1 segundo} one {Duela # segundo} other {Duela # segundo}}{MINUTES, plural, =1 {Duela 1 min} one {Duela # min} other {Duela # min}}{SECONDS, plural, =1 {Duela 1 minutu} one {Duela # minutu} other {Duela # minutu}}{HOURS, plural, =1 {Duela 1 ordu} one {Duela # ordu} other {Duela # ordu}}{DAYS, plural, =1 {Duela 1 egun} one {Duela # egun} other {Duela # egun}}{MONTHS, plural, =1 {Duela 1 hilabete} one {Duela # hilabete} other {Duela # hilabete}}{YEARS, plural, =1 {Duela 1 urte} one {Duela # urte} other {Duela # urte}}(hutsik)$1, $2, hautatuta.$1, $2, hautatu gabea.Web testuinguruaTresna-barra testuinguruaGogokoen testuinguruaHau eginbide berria da$1. $2.Web-orri izengabea$1 fitxategiaHautatu kargatu beharreko karpeta&Idazketaren noranzkoa&Lehenetsia&Ezkerretik eskuinera&Eskuinetik ezkerreraFamilia-taldeak kudeatuaEzaugarri hau erabiltzeko, nagusiagoa izan behar duzuLaster egongo da erabilgarri eginbide hauKargatu mugikorretik, gidalerroaren arabera desgaitutaIreki ikuspegi bizkorraItzuli ikuspegi osoraKorritu honainoEzkerreko ertzaEskuineko ertzaKorritu ezkerreraKorritu eskuineraOrdenatu gabe dago $1 zutabea.Goranzko ordenan dago ordenatuta $1 zutabea.Beheranzko ordenan dago ordenatuta $1 zutabea.$1 zutabea ez dago ordenatuta$1 zutabea$1 zutabea gorantz ordenatuta dago$1 zutabea beherantz ordenatuta dagoIdatzi kapturanKapturatu areaAtera argazkia pantaila-areariKapturatu zuzeneko areaLeihora ateraEz dago iradokizunik[Sinonimoak ez daude erabilgarri]Erakutsi sinonimoakEzkutatu sinonimoakGehitu hiztegianEditorearen ezarpenak…Aldatu 