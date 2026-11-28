const statusEl = document.getElementById('status');
const refreshBtn = document.getElementById('refresh-btn');
const studentListEl = document.getElementById('student-list');

// Original render function (unchanged core behavior)
function render(students) {
  studentListEl.innerHTML = '';
  
  students.forEach(student => {
    const li = document.createElement('li');
    li.innerHTML = `<span><strong>${student.name}</strong></span> <span>Grade: ${student.grade}</span>`;
    studentListEl.appendChild(li);
  });
}

async function loadStudents() {
  statusEl.textContent = 'Loading...';
  refreshBtn.disabled = true; // Disable button to prevent double-clicking mid-request
  
  try {
    const response = await fetch('students.json');
    
    // Check if the response is successful (handles 404, 500, etc.)
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    
    const students = await response.json();
    
    statusEl.textContent = ''; // Clear loading message on success
    render(students);
    
  } catch (error) {
    statusEl.textContent = 'Could not load student data. Please try again later.';
    console.error('Error fetching students:', error);
  } finally {
    // Re-enable the refresh button regardless of success or failure
    refreshBtn.disabled = false;
  }
}

// Event listener for the Refresh button
refreshBtn.addEventListener('click', loadStudents);

// Initial load when page opens
loadStudents();


/*TASK 3: DELIBERATE ERRORS & LOGGED COMMENTS

   1. Opening via file:// instead of Live Server:
   // Error: Access to fetch at 'file:///.../students.json' from origin 'null' has been blocked by CORS policy...
   // Explanation: Browsers block local file system fetches for security; requires an HTTP server protocol like Live Server.

   2. Removing a pair of quotes around a JSON key:
   // Error: SyntaxError: Expected property name or '}' in JSON at position 4
   // Explanation: The JSON specification strictly mandates double quotes around all keys.

   3. Removing 'await' from the fetch call and logging the variable:
   // Log output: Promise { <pending> }
   // Explanation: Omitting 'await' returns an unresolved Promise object instead of resolving the actual Response data. */