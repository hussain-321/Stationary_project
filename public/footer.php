<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<footer class="site-footer">
  <div class="footer-top">
    <div class="footer-container">
      <div class="footer-col">
        <h5>STATIONERY</h5>
        <p>Your one-stop shop for premium stationery items, office supplies, and school essentials. Quality and creativity delivered to your doorstep.</p>
      </div>

      <div class="footer-col">
        <h5>Quick Links</h5>
        <ul>
          <li><a href="index.php">&rsaquo; Home</a></li>
          <li><a href="shop.php">&rsaquo; Shop</a></li>
          <li><a href="about.php">&rsaquo; About Us</a></li>
          <li><a href="contact.php">&rsaquo; Contact</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Customer Care</h5>
        <ul>
          <li><a href="faq.php">&rsaquo; FAQs</a></li>
          <li><a href="shipping.php">&rsaquo; Shipping Policy</a></li>
          <li><a href="returns.php">&rsaquo; Return Policy</a></li>
          <li><a href="privacy.php">&rsaquo; Privacy Policy</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Follow Us</h5>
        <p>Stay connected with us on social media:</p>
        <div class="social-icons">
          <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
          <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    &copy; <?php echo date("Y"); ?> <span>STATIONERY</span>. All Rights Reserved.
  </div>
</footer>

<style>
/* ===== FOOTER CSS ===== */
.site-footer {
  font-family: 'Roboto', sans-serif;
  color: #333;
  background: #7d0fc240;
}

.footer-top {
  padding: 50px 0;
}

.footer-container {
  display: flex;
  flex-wrap: wrap;
  gap: 30px;
}

.footer-col {
  flex: 1 1 220px;
}

.footer-col h5 {
  color: #007bff;
  font-weight: 700;
  margin-bottom: 20px;
  letter-spacing: 1px;
}

.footer-col p {
  font-size: 14px;
  line-height: 1.8;
  color: #666;
}

.footer-col ul {
  list-style: none;
  padding: 0;
}

.footer-col ul li {
  margin-bottom: 10px;
}

.footer-col ul li a {
  color: #555;
  text-decoration: none;
  font-size: 14px;
  transition: 0.3s;
}

.footer-col ul li a:hover {
  color: #007bff;
}

.social-icons a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 35px;
  height: 35px;
  border-radius: 50%;
  margin-right: 8px;
  color: #fff;
  background: #007bff;
  text-decoration: none;
  transition: 0.3s;
}

.social-icons a:hover {
  opacity: 0.8;
}

.social-icons a i {
  font-size: 14px;
}

.footer-bottom {
  background: #212529;
  color: #bbb;
  text-align: center;
  padding: 15px 0;
  font-size: 13px;
}

.footer-bottom span {
  color: #fff;
  font-weight: bold;
}
</style>