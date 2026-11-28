let students = [];
let nextId = 1;
let activeFilter = "all";

const listEl = document.getElementById("list");
const statusEl = document.getElementById("status");
const refreshBtn = document.getElementById("refresh-btn");
const filterAllBtn = document.getElementById("filter-all");
const filterPassingBtn = document.getElementById("filter-passing");
const formEl = document.getElementById("student-form");
const nameInput = document.getElementById("student-name");
const scoreInput = document.getElementById("student-score");
const messageEl = document.getElementById("form-message");

function getVisibleRows() {
    if (activeFilter === "passing") {
        return students.filter(student => student.score >= 75);
    }
    return students;
}

function render(rows) {
    listEl.textContent = "";

    for (const student of rows) {
        const li = document.createElement("li");
        if (student.score < 75) {
            li.classList.add("failing");
        }

        const labelSpan = document.createElement("span");
        labelSpan.textContent = `${student.name} — ${student.score}%`;

        const deleteBtn = document.createElement("button");
        deleteBtn.type = "button";
        deleteBtn.dataset.id = String(student.id);
        deleteBtn.textContent = "Delete";

        li.appendChild(labelSpan);
        li.appendChild(deleteBtn);
        listEl.appendChild(li);
    }
}

async function loadStudents() {
    refreshBtn.disabled = true;
    statusEl.textContent = "Loading…";

    try {
        const res = await fetch("students.json");
        if (!res.ok) {
            throw new Error(`HTTP error ${res.status} (${res.statusText || "Request failed"})`);
        }

        const data = await res.json();
        students = data;
        nextId = students.reduce((maxId, student) => Math.max(maxId, student.id), 0) + 1;

        statusEl.textContent = "";
        render(getVisibleRows());
    } catch (error) {
        console.error("Failed to load students.json:", error);
        students = [];
        render(students);
        statusEl.textContent = "Could not load student data. Please check the file name or Live Server and try again.";
    } finally {
        refreshBtn.disabled = false;
    }
}

refreshBtn.addEventListener("click", loadStudents);

filterAllBtn.addEventListener("click", () => {
    activeFilter = "all";
    render(getVisibleRows());
});

filterPassingBtn.addEventListener("click", () => {
    activeFilter = "passing";
    render(getVisibleRows());
});

formEl.addEventListener("submit", (event) => {
    event.preventDefault();

    const trimmedName = nameInput.value.trim();
    const rawScore = scoreInput.value.trim();
    const numericScore = Number(rawScore);

    if (trimmedName === "" || rawScore === "" || Number.isNaN(numericScore)) {
        messageEl.textContent = "Please enter both a valid name and a numeric score.";
        return;
    }

    messageEl.textContent = "";

    students.push({
        id: nextId++,
        name: trimmedName,
        score: numericScore,
        section: "3-A"
    });

    render(getVisibleRows());
    formEl.reset();
    nameInput.focus();
});

listEl.addEventListener("click", (event) => {
    const deleteBtn = event.target.closest("button[data-id]");
    if (!deleteBtn || !listEl.contains(deleteBtn)) {
        return;
    }

    const targetId = Number(deleteBtn.dataset.id);
    students = students.filter(student => student.id !== targetId);
    render(getVisibleRows());
});

loadStudents();