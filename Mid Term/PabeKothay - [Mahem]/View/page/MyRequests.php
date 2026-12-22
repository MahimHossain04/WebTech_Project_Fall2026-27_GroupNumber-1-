<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests - PabeKothay</title>
    <link rel="stylesheet" href="../design/student1.css">
</head>
<body>

    <header>
        <div>
            <img src="../image/pabekothay logo 1.jpeg" alt="PabeKothay Logo">
            <strong>PabeKothay</strong>
        </div>
        <span><a href="StudentDetails.php" id="sp1">Student Portal</a></span>
    </header>

    <div>
        <nav>
            <ul>
                <li><a href="Marketplace.php">Marketplace & Item Details</a></li>
                <li><a href="MyRequests.php" class="active">Cart, Buy/Exchange</a></li>
                <li><a href="MyListings.php">My Posts & Profile</a></li>
            </ul>
        </nav>

        <main>
            <h1>Cart, Buy/Exchange & My Requests</h1>
            <p>Review cart items and totals, submit buy/exchange requests, and track request status.</p>

            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Request Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Engineering Book</td>
                        <td>Buy</td>
                        <td>Pending</td>
                        <td><a href="#">View</a></td>
                    </tr>
                    <tr>
                        <td>Arduino Lab Kit</td>
                        <td>Exchange</td>
                        <td>Approved</td>
                        <td><a href="#">View</a></td>
                    </tr>
                    <tr>
                        <td>Calculator</td>
                        <td>Buy</td>
                        <td>Completed</td>
                        <td><a href="#">View</a></td>
                    </tr>
                </tbody>
            </table>
        </main>
    </div>
    <footer>
        <p>&copy; 2026 PabeKothay. All rights reserved.</p>
    </footer>

</body>
</html>