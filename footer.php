    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      const hamburger = document.getElementById("hamburger");
      const mobileMenu = document.getElementById("mobileMenu");

      if (hamburger && mobileMenu) {
        hamburger.addEventListener("click", () => {
        mobileMenu.classList.toggle("active");
        hamburger.classList.toggle("active");
        });
      }

      document.querySelectorAll(".mobile-nav-link").forEach((link) => {
        link.addEventListener("click", () => {
          if (mobileMenu && hamburger) {
            mobileMenu.classList.remove("active");
            hamburger.classList.remove("active");
          }
        });
      });

      const searchToggle = document.getElementById("searchToggle");
      const searchBox = document.getElementById("searchBox");

      if (searchToggle && searchBox) {
        searchToggle.addEventListener("click", (e) => {
          e.stopPropagation();
          searchBox.classList.toggle("d-none");
          if (!searchBox.classList.contains("d-none")) {
            searchBox.querySelector(".search-input").focus();
          }
        });

        document.addEventListener("click", (e) => {
          if (!searchBox.contains(e.target) && e.target !== searchToggle) {
            searchBox.classList.add("d-none");
          }
        });
      }
    </script>

    <footer class="text-bg-white py-5">
      <div class="footer-content">
        <div class="row">
          <div class="col-md-3 ">
            <br />
            <img src="img/img12.jpg" alt="Logo" class="img-fluid w-80" />
            <br /><br /><br /><br />

            <h6 class="fw-bold ms-5 mt-3" style="letter-spacing: 4px">
              CONTACT US
            </h6>

            <address class="small text-secondary ms-5" style="letter-spacing: 1px">
              Address: 676 N Michigan Avenue<br />
              Location: Chicago, IL 60611, United States <br />
              Hotline: +1 (312) 555-0175<br />
            </address>

            <p class="small text-secondary ms-5 mt-3" style="letter-spacing: 1px">
              Email: thewatchword@gmail.com
            </p>
          </div>

          <div class="col-md-2 ms-5 mt-3">
            <h6 class="fw-bold" style="letter-spacing: 5px">BRANDS</h6>

            <p class="mb-1">
              <a href="product-info-rolex" class="text-decoration-none text-secondary small">ROLEX</a>
            </p>
            <p class="mb-1">
              <a href="product-info-cartier" class="text-decoration-none text-secondary small">CARTIER</a>
            </p>
            <p class="mb-1">
              <a href="product-info-calvin" class="text-decoration-none text-secondary small">CALVIN KLEIN</a>
            </p>
          </div>

          <div class="col-md-2 mt-3">
            <h6 class="fw-bold" style="letter-spacing: 4px">
              CLIENT SERVICES
            </h6>
            <p class="mb-1">
              <a href="#" class="text-decoration-none text-secondary small">FAQs</a>
            </p>
             <p class="mb-1" style="letter-spacing: 1px">
              <a href="#" class="text-decoration-none text-secondary small">
                Luxury Watch Maintenance & Spa
              </a>
            </p>

            <p class="mb-1" style="letter-spacing: 1px">
              <a href="#" class="text-decoration-none text-secondary small"
                >Custom Leather Straps for Rolex & Cartier
              </a>
            </p>

            <p class="mb-0" style="letter-spacing: 1px">
              <a href="#" class="text-decoration-none text-secondary small"
                >Bespoke Watch & Phone Personalization
              </a>
            </p>
            <br />

            <h6 class="fw-bold mt-4" style="letter-spacing: 3px">POLICIES</h6>

            <p class="mb-1">
              <a href="#" class="text-decoration-none text-secondary small">
                International Warranty Policy
              </a>
            </p>
            <p class="mb-1">
              <a href="#" class="text-decoration-none text-secondary small">
                Return & Refund Policy
              </a>
            </p>
            <p class="mb-1">
              <a href="#" class="text-decoration-none text-secondary small">
                Shipping & Delivery Policy
              </a>
            </p>
          </div>

          <div class="col-md-4">
            <img src="img/img15.jpg" alt="Logo" class="img-fluid m-4 mt-3" />
            <img src="img/img16.jpg" alt="Logo" class="img-fluid m-4 mt-3" />
          </div>
        </div>
      </div>
    </footer>

  </body>
</html>