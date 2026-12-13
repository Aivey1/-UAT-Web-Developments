// Read JSON generated from the actual database and filter by group size.
const data = document.getElementById('tourData');
if (data) {
 const tours = JSON.parse(data.textContent);
 const input = document.getElementById('seats');
 input.addEventListener('input', () => {
  const minimum = Math.max(0, Number(input.value) || 0);
  const matches = tours.filter(t => Number(t.seats) >= minimum);
  const body = document.getElementById('tourRows');
  body.replaceChildren();
  for (const tour of matches) {
   const row = body.insertRow();
   for (const key of ['name','duration_days','seats']) row.insertCell().textContent = tour[key];
  }
  document.getElementById('count').textContent = matches.length === 0 ? 'No tours match. Try fewer seats.' : matches.length + (matches.length === 1 ? ' tour' : ' tours');
 });
}