const initialStudents = [
    { id: 1, name: "Ana", score: 88, section: "3-A" },
    { id: 2, name: "Marco", score: 92, section: "3-A" },
    { id: 3, name: "Jules", score: 70, section: "3-B" },
    { id: 4, name: "Tessa", score: 85, section: "3-B" },
    { id: 5, name: "Liam", score: 99, section: "3-A" }
];

let students = initialStudents.map(student => ({ ...student }));
let nextId = students.reduce((maxId, student) => Math.max(maxId, student.id), 0) + 1;
let activeFilter = "all";

const listEl = document.getElementById("list");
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

render(getVisibleRows());