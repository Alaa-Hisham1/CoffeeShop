<?php
// include config
require_once __DIR__ .'/../includes/config.php';

// Include header
$page_css_file = 'menu-style.css';
require_once __DIR__.'/../includes/header.php';
?>

<div class="menu">
    <h1>Coffee Shop Menu</h1>
    <table class="menu-table">
      <thead>
        <tr>
          <th>Item</th>
          <th>Description</th>
          <th>Price</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td data-label="Item">Espresso</td>
          <td data-label="Description">Strong and bold shot of coffee</td>
          <td data-label="Price">$2.50</td>
        </tr>
        <tr>
          <td data-label="Item">Cappuccino</td>
          <td data-label="Description">Espresso with steamed milk and foam</td>
          <td data-label="Price">$3.50</td>
        </tr>
        <tr>
          <td data-label="Item">Latte</td>
          <td data-label="Description">Smooth blend of coffee and milk</td>
          <td data-label="Price">$4.00</td>
        </tr>
        <tr>
          <td data-label="Item">Mocha</td>
          <td data-label="Description">Chocolate flavored coffee with milk</td>
          <td data-label="Price">$4.50</td>
        </tr>
        
      </tbody>
    </table>
  </div>



  <?php
// Include footer
require_once __DIR__.'/../includes/footer.php';
?>
