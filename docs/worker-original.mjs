export default {
  async fetch(request) {
    const url = new URL(request.url);
    const azureHost = "fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net";

    url.hostname = azureHost;

    const modifiedHeaders = new Headers(request.headers);
    modifiedHeaders.set("Host", azureHost);
    modifiedHeaders.set("X-Forwarded-Host", "fresapos.karedit.com.mx");

    const modifiedRequest = new Request(url.toString(), {
      method: request.method,
      headers: modifiedHeaders,
      body: request.body,
      redirect: "manual"
    });

    return fetch(modifiedRequest);
  }
};
