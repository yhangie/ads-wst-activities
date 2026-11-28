// Task 1 — Counter
const counterDisplay = document.getElementById("counter");
const plusBtn = document.getElementById("plusBtn");
const minusBtn = document.getElementById("minusBtn");

let count = 0;

plusBtn.addEventListener("click", () => {
  count++;
  counterDisplay.textContent = count;
});

minusBtn.addEventListener("click", () => {
  if (count > 0) {
    count--;
    counterDisplay.textContent = count;
  }
});

// Task 2 — To-Do List
const todoInput = document.getElementById("todoInput");
const addBtn = document.getElementById("addBtn");
const todoList = document.getElementById("todoList");

addBtn.addEventListener("click", () => {
  const text = todoInput.value.trim();
  if (text !== "") {
    const li = document.createElement("li");
    li.textContent = text;
    todoList.appendChild(li);
    todoInput.value = "";
  }
});

todoList.addEventListener("click", (e) => {
  if (e.target.tagName === "LI") {
    e.target.remove();
  }
});

// Task 3 — Fetch and Display
const userList = document.getElementById("userList");

async function loadUsers() {
  try {
    const response = await fetch("https://jsonplaceholder.typicode.com/users");
    if (!response.ok) throw new Error("Network error");
    const users = await response.json();

    users.forEach(user => {
      const li = document.createElement("li");
      li.textContent = user.name; // safe with textContent
      userList.appendChild(li);
    });
  } catch (err) {
    userList.textContent = "Failed to load users.";
    console.error(err);
  }
}

loadUsers();
