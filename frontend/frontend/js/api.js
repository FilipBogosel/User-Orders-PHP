const API_BASE = "http://localhost:8888/User-Orders-PHP/PHPBackend/backend_php/api"; 

async function request(method, path, data = null) {
  const options = { method, credentials: "include", headers: {} };
  if (data) {
    options.headers["Content-Type"] = "application/json";
    options.body = JSON.stringify(data);
  }
  const res = await fetch(API_BASE + path, options);
  if (res.status === 401) {
    window.location.href = "login.html";
    return null;
  }
  return res.json();
}

export const api = {
  get: (path) => request("GET", path),
  post: (path, data) => request("POST", path, data),
  del: (path) => request("DELETE", path),
};
