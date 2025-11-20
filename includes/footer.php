</main>

<footer class="site-footer">
    <div class="footer-container">
        <p class="footer-copy">&copy; <?php echo date('Y'); ?> SHOPPING KAART — All rights reserved.</p>
        <div class="social-links">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
        </div>
    </div>
</footer>

<style>
/* --- Footer Specific Styles (Should be in your main CSS if possible, but included here for completeness) --- */
.site-footer {
    /* Uses the primary color from the header theme */
    background: var(--primary-color); 
    color: var(--card-background);
    padding: 30px 0;
    margin-top: 50px; /* Add space above footer */
}
.footer-container {
    width: 90%; 
    max-width: 1400px; /* Consistent with header and main containers */
    margin: 0 auto; 
    display: flex; 
    flex-wrap: wrap; 
    justify-content: space-between; 
    align-items: center;
    padding: 0 30px; /* Padding from the main container */
}

.footer-copy {
    margin: 0; 
    font-size: 14px;
    font-family: var(--font-family-secondary);
    color: var(--text-color-light); /* Subdued text color */
}

.social-links {
    display: flex; 
    gap: 20px;
}

.social-links a {
    color: var(--card-background); /* White/Card background color */
    text-decoration: none; 
    font-size: 18px;
    transition: color 0.3s;
}

.social-links a:hover {
    color: var(--accent-color); /* Gold hover effect */
}

@media(max-width:600px) {
    .footer-container {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
}
</style>

<script src="/js/main.js"></script>
<script>
    // Optional: smooth scroll or other JS functionality
</script>
</body>
</html>