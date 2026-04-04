</main> <!-- End of main -->

<!-- Start of the footer section -->
<footer class="site-footer">  <!-- site-footer is our custom footer class -->

  <div class="container-fluid px-3 px-md-4 py-3"> <!-- Full-width container with padding -->
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
    <!-- Footer layout — stacked on small screens for readability, then switches to a horizontal layout on medium screens and up, with space between the left and right sections -->

      <div class="footer-left d-flex flex-column flex-md-row align-items-start align-items-md-center gap-3 gap-md-4" id="footerAccordion">
       <!-- Left side of the footer: this contains the collapsible footer items.
        We use the parent id footerAccordion together with Bootstrap collapse so only one section stays open at a time.
        This also lets us show extra information in the footer without creating separate pages. -->

        <div class="footer-item"> <!-- About section -->         
          <button class="footer-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#footerAbout" aria-expanded="false" aria-controls="footerAbout">
            About Delicieux
          </button> <!-- Button that opens and closes the About section -->
          
          <div class="collapse footer-dropdown" id="footerAbout" data-bs-parent="#footerAccordion"> <!-- Collapsible content for the About section -->
            
            <div class="footer-content">
              Delicieux is a social recipe-sharing platform where food lovers can create profiles, upload recipes, and explore dishes shared by others.
            </div>
          </div>
        </div>

        <div class="footer-item">  <!-- Contact section -->
          <button class="footer-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#footerContact" aria-expanded="false" aria-controls="footerContact">
            Contact Us
          </button> <!-- Button that opens and closes the Contact section -->
          
          <div class="collapse footer-dropdown" id="footerContact" data-bs-parent="#footerAccordion">
            <!-- Collapsible content for the Contact section -->

           <div class="footer-content">
                <strong>Contact us:</strong><br>
                        Email: info@delicieux.com<br>
                        Phone: +46 70 123 45 67<br>
                        Address: Storgatan 12, 511 54 Kinna, Sweden
           </div>
          </div>
        </div>

      </div>

      <div class="footer-copy text-md-end"> <!-- Right side of the footer. We use date('Y') to print the current year automatically. -->
        &copy; <?= date('Y'); ?> Delicieux. All rights reserved.
      </div>

    </div>
  </div>
</footer>

<!-- Loads Bootstrap JavaScript for interactive features like dropdowns and collapse -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body> <!-- End of body -->

</html> <!-- End of HTML document -->
