/*
Task 3 — Deliberate Breakage Log (Reproduced & Fixed)

1. Opening via file:// instead of Live Server:
   Error: "Fetch API cannot load file:///.../week6/students.json. URL scheme \"file\" is not supported." (followed by TypeError: Failed to fetch)
   Why: Browsers block fetch() requests to local file:// URLs due to CORS and same-origin security restrictions, so an HTTP server like Live Server is required.

2. Removing a pair of quotes around a key in students.json (e.g., { id: 1 }):
   Error: "SyntaxError: Unexpected token 'i', \"[\\n  { id: 1\"... is not valid JSON"
   Why: Strict JSON syntax requires double-quoted property names, so the JSON parser fails on the unquoted identifier `id` while expecting `"` or `}`.

3. Removing one await (e.g., const data = res.json(); without await):
   Logged value: "Promise {<pending>}"
   Why: res.json() is asynchronous and returns a Promise object rather than the parsed array until await unwraps its resolved value.
*/
