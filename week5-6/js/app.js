const name = "GEMMARY";
const classList = [
    { name: "Kuwit", score: 88, section: "3-A" },
    { name: "Benluga", score: 92, section: "3-A" },
    { name: "KenKai", score: 70, section: "3-B" },
    { name: "Gawgaw", score: 85, section: "3-B" },
    { name: "Yang", score: 99, section: "3-A" }
];
const scoresToTest = [95, 88, 75, 74, 0];

const scoreInput = document.getElementById("score-input");
const scoreResult = document.getElementById("score-result");
const sectionSelect = document.getElementById("section-select");
const passedCheckbox = document.getElementById("passed-checkbox");
const studentList = document.getElementById("student-list");
const classSummary = document.getElementById("class-summary");
const outputLog = document.getElementById("output-log");

function transmute(score) {
    if (score >= 90) {
        return "Excellent";
    }
    if (score >= 75) {
        return "Passed";
    }
    return "Needs improvement";
}

const transmuteArrow = (score) => {
    if (score >= 90) {
        return "Excellent";
    }
    if (score >= 75) {
        return "Passed";
    }
    return "Needs improvement";
};

function logOutput(message) {
    console.log(message);
    outputLog.textContent += `${message}\n`;
}

function renderStudents() {
    const section = sectionSelect.value;
    const passedOnly = passedCheckbox.checked;
    const visibleStudents = classList.filter((student) => {
        const matchesSection = section === "ALL" || student.section === section;
        const matchesScore = !passedOnly || student.score >= 75;
        return matchesSection && matchesScore;
    });

    studentList.replaceChildren();
    visibleStudents.forEach((student) => {
        const item = document.createElement("li");
        item.textContent = `${student.name} — ${student.score}% (${student.section})`;
        studentList.appendChild(item);
    });

    const average = visibleStudents.length
        ? (visibleStudents.reduce((sum, student) => sum + student.score, 0) / visibleStudents.length).toFixed(2)
        : "N/A";
    classSummary.textContent =
        `${visibleStudents.length} student${visibleStudents.length === 1 ? "" : "s"} shown; average score: ${average}%`;
}

function evaluateScore() {
    const rawScore = scoreInput.value.trim();
    const score = Number(rawScore);
    if (rawScore === "" || !Number.isFinite(score) || score < 0 || score > 100) {
        scoreResult.textContent = "Enter a score from 0 to 100.";
        scoreInput.focus();
        return;
    }

    const result = `Score ${score}: ${transmute(score)}`;
    scoreResult.textContent = result;
    logOutput(result);
}

function testPresets() {
    const results = scoresToTest.map((score) => `Score ${score}: ${transmute(score)}`);
    scoreResult.textContent = results.join(" | ");
    results.forEach(logOutput);
}

function demonstrateCopy() {
    const referenceDemo = classList.map((student) => ({ ...student }));
    const copy = referenceDemo;
    copy[0].score = 100;
    logOutput(`Shared reference changes its source: ${referenceDemo[0].name} now has ${referenceDemo[0].score}%`);
    logOutput(`Class list remains unchanged: ${classList[0].name} has ${classList[0].score}%`);

    const safeCopy = referenceDemo.map((student) => ({ ...student }));
    safeCopy[0].score = 95;
    logOutput(`Safe copy changed: ${safeCopy[0].name} has ${safeCopy[0].score}%`);
    logOutput(`Safe copy source remains: ${referenceDemo[0].name} has ${referenceDemo[0].score}%`);
}

document.getElementById("eval-score-btn").addEventListener("click", evaluateScore);
document.getElementById("test-presets-btn").addEventListener("click", testPresets);
document.getElementById("copy-demo-btn").addEventListener("click", demonstrateCopy);
document.getElementById("clear-log-btn").addEventListener("click", () => {
    outputLog.textContent = "";
});
sectionSelect.addEventListener("change", renderStudents);
passedCheckbox.addEventListener("change", renderStudents);
scoreInput.addEventListener("keydown", (event) => {
    if (event.key === "Enter") {
        evaluateScore();
    }
});

logOutput(`Hello, ${name}! Welcome to JavaScript.`);

const score = 0;
logOutput(`Score ${score}: ${transmute(score)}`);
logOutput(`Passed: ${score >= 75}`);

const qty = "5";
const price = 20;
logOutput(`String concatenation: ${qty + price}`);
logOutput(`Numeric multiplication: ${Number(qty) * price}`);
logOutput(`Loose equality: ${qty == 5}`);
logOutput(`Strict equality: ${qty === 5}`);

scoresToTest.forEach((testScore) => {
    logOutput(`Score ${testScore}: ${transmute(testScore)} | Arrow: ${transmuteArrow(testScore)}`);
});

const names = classList.map((student) => student.name);
logOutput(`All names: ${names.join(", ")}`);
const passedStudents = classList.filter((student) => student.score >= 75);
logOutput(`Passing students: ${passedStudents.map((student) => student.name).join(", ")}`);
const sectionA = classList
    .filter((student) => student.section === "3-A")
    .map((student) => `${student.name} — ${student.score}%`);
logOutput(`Section 3-A: ${sectionA.join(", ")}`);
const total = classList.reduce((sum, student) => sum + student.score, 0);
logOutput(`Class average: ${(total / classList.length).toFixed(2)}`);

renderStudents();
