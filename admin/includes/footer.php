    </main>

    <!-- Simple script for active nav styling based on current path -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const path = window.location.pathname;
            const page = path.split("/").pop();
            if(page === "dashboard.php" || page === "") document.getElementById("nav-dashboard")?.classList.add("active");
            if(page === "skills.php") document.getElementById("nav-skills")?.classList.add("active");
            if(page === "projects.php") document.getElementById("nav-projects")?.classList.add("active");
            if(page === "academic.php") document.getElementById("nav-academic")?.classList.add("active");
            if(page === "certifications.php") document.getElementById("nav-certifications")?.classList.add("active");
            if(page === "experiences.php") document.getElementById("nav-experiences")?.classList.add("active");
            if(page === "cv_upload.php") document.getElementById("nav-cv")?.classList.add("active");
            if(page === "socials.php") document.getElementById("nav-socials")?.classList.add("active");
            if(page === "settings.php") document.getElementById("nav-settings")?.classList.add("active");
        });
    </script>
</body>
</html>
