<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="col-lg-3">
  <h2 class="pb-4 fw-semibold" style="color: #7d0fc2bd;">Arts Categories</h2>
  <div class="accordion" id="artsAccordion">

    <div class="accordion-item">
      <h2 class="accordion-header" id="headingOne">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
          Stationery
        </button>
      </h2>
      <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#artsAccordion">
        <div class="accordion-body p-0">
          <ul class="list-unstyled ps-3 mb-3">
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Greeting Cards</a></li>
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Files & Folders</a></li>
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Notebooks</a></li>
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Pens & Pencils</a></li>
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Art Supplies</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
          Gift & Dolls
        </button>
      </h2>
      <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#artsAccordion">
        <div class="accordion-body p-0">
          <ul class="list-unstyled ps-3 mb-3">
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Gift Articles</a></li>
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Dolls & Toys</a></li>
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Decorative Items</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="headingThree">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
          Personal Care
        </button>
      </h2>
      <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#artsAccordion">
        <div class="accordion-body p-0">
          <ul class="list-unstyled ps-3 mb-3">
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Beauty Products</a></li>
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Hand Bags & Wallets</a></li>
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Fragrances</a></li>
            <li><a href="#" class="text-decoration-none text-dark d-block py-1">Skincare Items</a></li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</div>

<style>
/* ===== CUSTOM ACCORDION STYLES ===== */
.accordion-button {
  font-size: 18px;
  color: #333;
  font-weight: 500;
  transition: color 0.3s;
}

.accordion-button:hover {
  color: #007bff;
}

.accordion-button:focus {
  box-shadow: none;
}

.accordion-body a {
  font-size: 15px;
  color: #555;
  transition: color 0.3s;
}

.accordion-body a:hover {
  color: #007bff;
  text-decoration: underline;
}

.accordion-body {
  background-color: #f9f9f9;
}

h2.pb-4 {
  font-size: 24px;
}

@media (max-width: 768px) {
  h2.pb-4 {
    font-size: 22px;
  }
  .accordion-button {
    font-size: 16px;
  }
  .accordion-body a {
    font-size: 14px;
  }
}
</style>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>