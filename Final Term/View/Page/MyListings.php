<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PabeKothay - My Posts & Profile</title>
  <link rel="stylesheet" href="../Design/studentlisten.css" />
</head>
<body>
  <header class="header">
    <div class="brand">
      <span class="brand-logo">P</span>
      <span>PabeKothay</span>
    </div>
    <div class="portal-label">Student Portal</div>
  </header>
  <div class="layout">

    <aside class="sidebar">
      <a href="Marketplace.php" class="nav-item">Marketplace & Item Details</a>
      <a href="MyRequests.php" class="nav-item">Cart, Buy/Exchange</a>
      <a href="MyListings.php" class="nav-item active">My Posts & Profile</a>
    </aside>
    <main class="content">
      <h1>My Posts, Create Post & Profile</h1>
      <form id="listingForm" class="form-card" onsubmit="addRow(); return false;">
        <input type="text"   id="title"  placeholder="Listing Name (e.g., Physics Notes)" />
        <input type="number" id="price"  placeholder="Price in TK" min="0" />
        <select id="status">
          <option value="Active">Active</option>
          <option value="Under Review">Under Review</option>
          <option value="Sold">Sold</option>
        </select>
        <button type="submit" class="add-btn">Add Listing</button>
      </form>
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>My Listing</th>
              <th>Price</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="tbody"></tbody>
        </table>
      </div>
    </main>

  </div>
  <footer class="footer">
    &copy; 2026 PabeKothay. All rights reserved.
  </footer>

  <script src="../JS/student-validation.js"> </script>
</body>
</html>