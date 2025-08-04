function loadPage(page) {
    fetch(`pages/${page}`)
      .then(response => {
        if (!response.ok) throw new Error("Page not found");
        return response.text();
      })
      .then(html => {
        document.getElementById('content').innerHTML = html;
      })
      .catch(err => {
        document.getElementById('content').innerHTML = "<p>Failed to load content.</p>";
      });
  }
  
  function startClock() {
    const clock = document.getElementById("clock");
    if (!clock) return;
  
    setInterval(() => {
      const now = new Date();
      clock.textContent = now.toLocaleTimeString();
    }, 1000);
  }
  
  document.addEventListener("DOMContentLoaded", () => {
    // Load home page initially
    loadPage('home.php');
  
    // Sidebar links
    document.querySelectorAll(".sidebar a[data-page]").forEach(link => {
      link.addEventListener("click", (e) => {
        e.preventDefault();
        const page = e.target.getAttribute("data-page");
        loadPage(page);
      });
    });
  
    // Logo click
    const logo = document.getElementById("logo");
    if (logo) {
      logo.addEventListener("click", (e) => {
        e.preventDefault();
        loadPage("home.php");
      });
    }
  
    // Start clock
    startClock();
  });
  