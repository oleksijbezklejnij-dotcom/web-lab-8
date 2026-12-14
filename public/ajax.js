"use strict";
const joke = document.getElementById("joke");
const another = document.getElementById("another");
let previous = "";
function request(method, url, body, json, done) {
  const xhr = new XMLHttpRequest();
  xhr.open(method, url, true);
  xhr.timeout = 12000;
  if (json) xhr.setRequestHeader("Accept", "application/json");
  xhr.onload = () => done(xhr.status, xhr.responseText);
  xhr.onerror = xhr.ontimeout = () => done(0, "");
  xhr.send(body);
}
another.addEventListener("click", () => {
  another.disabled = true;
  request("GET", "jokes.txt", null, false, (status, text) => {
    another.disabled = false;
    if (status !== 200) {
      joke.textContent = "Не вдалося завантажити файл жартів.";
      return;
    }
    const lines = text.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
    const choices = lines.length > 1 ? lines.filter(s => s !== previous) : lines;
    previous = choices[Math.floor(Math.random() * choices.length)] || "У файлі ще немає жартів.";
    joke.textContent = previous;
  });
});
const form = document.getElementById("survey");
form.addEventListener("submit", event => {
  event.preventDefault();
  const button = form.querySelector("button");
  if (button.disabled) return;
  button.disabled = true;
  const feedback = document.getElementById("feedback");
  feedback.textContent = "Надсилання…";
  request("POST", form.action, new FormData(form), true, (status, text) => {
    button.disabled = false;
    try { feedback.textContent = JSON.parse(text).message; }
    catch { feedback.textContent = "Не вдалося отримати підтвердження від сервера."; }
    if (status === 201) form.reset();
  });
});
