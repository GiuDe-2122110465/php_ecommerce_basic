同步应用(OneDrive.exe)使用 OIDC 身份验证来验证对本地 SharePoint Server 的请求(如果受服务器支持)。若要使用此设置，还必须启用“指定 SharePoint Server URL 和组织名称”。此设置仅影响 OneDrive for Business 同步功能。它不会影响 SharePoint Online 中的同步团队网站。

如果启用此设置，则可以选择以下两个选项之一:

禁用 OIDC 身份验证: 即使服务器配置为支持，同步应用也不会尝试使用 OIDC 身份验证与 SharePoint Server 通信。

启用 OIDC 身份验证: 如果服务器配置为支持，同步应用将尝试使用 OIDC 身份验证与 SharePoint Server 通信。

如果禁用或未配置此设置，同步应用将尝试使用服务器支持的旧网络身份验证方案。</string>

      <string id="DisableOIDC">禁用 OIDC 身份验证</string>
      <string id="EnableOIDC">启用 OIDC 身份验证</string>

      <string id="SharePointOnPremApplicationIdUri">为 OIDC 指定 Entra 应用程序的应用程序 ID URI</string>
      <string id="SharePointOnPremApplicationIdUri_help">如果 OIDC 的 Entra 应用程序与 SharePoint Server URL 不同，则使用此设置可以指定应用程序 ID URI。若要使用此设置，还必须启用“允许使用 OIDC 身份验证从 SharePoint Server 同步内容”。此设置仅影响OneDrive for Business同步功能。它不会影响 SharePoint Online 中的团队网站同步。

如果启用此设置并提供应用程序 ID URI，则此值将用于对 SharePoint Server 的请求。

如果禁用或未配置此设置，我们将改用 SharePoint Server URL 作为应用程序 ID URI。</string>

      <!-- Disable tutorial in the FRE -->
      <string id="DisableFRETutorial">禁用在 OneDrive 安装程序结束时显示的教程</string>
      <string id="DisableFRETutorial_help">此设置可阻止在 OneDrive 安装结束时在 Web 浏览器中启动教程。

如果启用此设置，则用户在完成 OneDrive 安装后看不到教程。

如果禁用或不配置此设置，则在 OneDrive 安装结束时将显示教程。</string>

      <!-- 