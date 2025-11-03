// ===============================
// Dynamic Sidebar Navigation
// ===============================
document.addEventListener("DOMContentLoaded", () => {
  const links = document.querySelectorAll(".sidebar-menu a");
  const mainContent = document.getElementById("main-content");

  // ✅ Load default page (Users)
  loadPage("users/users.php");

  // ✅ Handle sidebar clicks
  links.forEach(link => {
    link.addEventListener("click", e => {
      e.preventDefault();
      const url = link.getAttribute("href");

      // Highlight active link
      links.forEach(l => l.classList.remove("active"));
      link.classList.add("active");

      // Load new content
      loadPage(url);
    });
  });

  // ✅ Dynamic content loader
  function loadPage(url) {
    mainContent.innerHTML = `<div class="loader">Loading...</div>`;

    fetch(url)
      .then(res => {
        if (!res.ok) throw new Error(`Failed to load ${url}`);
        return res.text();
      })
      .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, "text/html");
        mainContent.innerHTML = doc.body ? doc.body.innerHTML : html;

        // Run any inline JS in loaded content
        const scripts = doc.querySelectorAll("script");
        scripts.forEach(oldScript => {
          const newScript = document.createElement("script");
          if (oldScript.src) newScript.src = oldScript.src;
          else newScript.textContent = oldScript.textContent;
          mainContent.appendChild(newScript);
        });
      })
      .catch(err => {
        mainContent.innerHTML = `<p style="color:red;">Error: ${err.message}</p>`;
        console.error(err);
      });
  }
});
