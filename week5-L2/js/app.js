// Task 1 — A reusable function (Core)

function transmute(score) {
  if (score >= 90) {
    return "Excellent";
  } else if (score >= 75) {
    return "Passed";
  } else {
    return "Needs improvement";
  }
}

const scoresToTest = [95, 88, 75, 74, 0];

console.log("--- Task 1: Function declaration ---");
for (const score of scoresToTest) {
  console.log(`Score ${score}: ${transmute(score)}`);
}

const transmuteArrow = (score) => {
  if (score >= 90) {
    return "Excellent";
  } else if (score >= 75) {
    return "Passed";
  } else {
    return "Needs improvement";
  }
};

console.log("--- Task 1: Arrow function comparison ---");
for (const score of scoresToTest) {
  const declarationResult = transmute(score);
  const arrowResult = transmuteArrow(score);
  console.log(
    `Score ${score}: ${arrowResult} | Matches declaration: ${declarationResult === arrowResult}`
  );
}

// Task 2 — Work a class list (Core)
const classList = [
  { name: "Ana", score: 88, section: "3-A" },
  { name: "Marco", score: 92, section: "3-A" },
  { name: "Jules", score: 70, section: "3-B" },
  { name: "Tessa", score: 85, section: "3-B" },
  { name: "Liam", score: 99, section: "3-A" },
];

const allNames = classList.map((student) => student.name);
const passedStudents = classList.filter((student) => student.score >= 75);
const sectionAFormatted = classList
  .filter((student) => student.section === "3-A")
  .map((student) => `${student.name} — ${student.score}%`);
const totalScore = classList.reduce((sum, student) => sum + student.score, 0);
const classAverage = (totalScore / classList.length).toFixed(2);

console.log("--- Task 2: Class list results ---");
console.log("All names:", allNames);
console.log("Passed (>= 75):", passedStudents);
console.log("Section 3-A:", sectionAFormatted);
console.log("Class average:", classAverage);
console.log("Original classList (unmutated):", classList);

// Task 3 — Prove the reference trap (Challenge)
console.log("--- Task 3: Reference trap ---");
const copy = classList;
copy[0].score = 60;

console.log("Original classList after mutating copy:", classList);

const safeCopy = classList.map((student) => ({ ...student }));
safeCopy[0].score = 96;

console.log("Safe copy after changing score:", safeCopy);
console.log("Original classList protected:", classList);

console.log(
  "Why const didn't prevent it: const prevents reassigning the variable name, not mutating the array's contents or object properties."
);