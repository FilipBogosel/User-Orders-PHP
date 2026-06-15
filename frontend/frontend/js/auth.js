import { api } from "./api.js";

export async function requireAuth() {
  const session = await api.get("/checkSession.php");
  if (!session) return; // api.js already redirected to /login.html
  return session; // { logged_in: true, username: 'admin' }
}

export async function logout() {
  await api.post("/logout.php");
  window.location.href = "login.html";
}
