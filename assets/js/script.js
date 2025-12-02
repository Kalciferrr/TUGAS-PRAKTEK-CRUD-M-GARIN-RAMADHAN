// theme toggle
(function(){
  function toggleTheme() {
    document.documentElement.classList.toggle('dark');
    const t = document.documentElement.classList.contains('dark') ? 'Light' : 'Dark';
    localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
    document.querySelectorAll('#themeToggle,#themeToggle2').forEach(btn=>btn.textContent = t);
  }
  document.getElementById('themeToggle')?.addEventListener('click', toggleTheme);
  document.getElementById('themeToggle2')?.addEventListener('click', toggleTheme);
  // load
  const s = localStorage.getItem('theme');
  if (s === 'dark') document.documentElement.classList.add('dark');
  document.querySelectorAll('#themeToggle,#themeToggle2').forEach(btn=>{
    if (document.documentElement.classList.contains('dark')) btn.textContent='Light'; else btn.textContent='Dark';
  });
})();