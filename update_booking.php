<?php
// Connect to DB
$con = mysqli_connect("localhost", "root", "", "movie_website");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// If form submitted -> update record
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $movie_name = $_POST['movie_name'];
    $show_date = $_POST['show_date'];
    $show_time = $_POST['show_time'];
    $ticket_type = $_POST['ticket_type'];
    $ticket_qty = intval($_POST['ticket_qty']);
    $total_price = floatval($_POST['total_price']); // frontend se auto calculate hoga

    $stmt = $con->prepare("UPDATE bookings 
        SET movie_name=?, show_date=?, show_time=?, ticket_type=?, ticket_qty=?, total_price=? 
        WHERE id=?");
    $stmt->bind_param("ssssidi", $movie_name, $show_date, $show_time, $ticket_type, $ticket_qty, $total_price, $id);

    if ($stmt->execute()) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error updating record: " . $con->error;
    }
} else {
    // Show form with existing data
    $id = $_GET['id'] ?? null;

    if (!$id) {
        echo "No booking ID specified.";
        exit;
    }

    $stmt = $con->prepare("SELECT * FROM bookings WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo "Booking not found.";
        exit;
    }

    $booking = $result->fetch_assoc();
}
?>

<h2>Update Booking</h2>
<form method="POST" action="update_booking.php" id="updateForm">
    <input type="hidden" name="id" value="<?= htmlspecialchars($booking['id']) ?>">

    <label for="movie_name">Select Movie:</label>
    <select name="movie_name" id="movie_name" required>
        <option value="Avengers: Endgame" <?= ($booking['movie_name'] == 'Avengers: Endgame') ? 'selected' : ''; ?>>Avengers: Endgame</option>
        <option value="The Dark Knight" <?= ($booking['movie_name'] == 'The Dark Knight') ? 'selected' : ''; ?>>The Dark Knight</option>
        <option value="Interstellar" <?= ($booking['movie_name'] == 'Interstellar') ? 'selected' : ''; ?>>Interstellar</option>
        <option value="Inception" <?= ($booking['movie_name'] == 'Inception') ? 'selected' : ''; ?>>Inception</option>
    </select><br><br>

    <label>Show Date:</label>
<select name="show_date" required>
    <option value="2025-10-01" <?= $booking['show_date'] == '2025-10-01' ? 'selected' : '' ?>>Oct 1, 2025</option>
    <option value="2025-10-02" <?= $booking['show_date'] == '2025-10-02' ? 'selected' : '' ?>>Oct 2, 2025</option>
    <option value="2025-10-03" <?= $booking['show_date'] == '2025-10-03' ? 'selected' : '' ?>>Oct 3, 2025</option>
    <option value="2025-10-04" <?= $booking['show_date'] == '2025-10-04' ? 'selected' : '' ?>>Oct 4, 2025</option>
</select><br><br>

<label>Show Time:</label>
<select name="show_time" required>
    <option value="12:00" <?= $booking['show_time'] == '12:00' ? 'selected' : '' ?>>12:00 PM</option>
    <option value="15:00" <?= $booking['show_time'] == '15:00' ? 'selected' : '' ?>>03:00 PM</option>
    <option value="18:00" <?= $booking['show_time'] == '18:00' ? 'selected' : '' ?>>06:00 PM</option>
    <option value="21:00" <?= $booking['show_time'] == '21:00' ? 'selected' : '' ?>>09:00 PM</option>
</select><br><br>

    <label>Ticket Type:</label>
    <select name="ticket_type" id="ticket_type" required>
        <option value="normal" <?= $booking['ticket_type'] == 'normal' ? 'selected' : '' ?>>Normal</option>
        <option value="premium" <?= $booking['ticket_type'] == 'premium' ? 'selected' : '' ?>>Premium</option>
        <option value="vip" <?= $booking['ticket_type'] == 'vip' ? 'selected' : '' ?>>VIP</option>
    </select><br><br>

    <label>Ticket Quantity:</label>
    <input type="number" name="ticket_qty" id="ticket_qty" min="1" value="<?= htmlspecialchars($booking['ticket_qty']) ?>" required><br><br>

    <label>Total Price ($):</label>
    <input type="number" name="total_price" id="total_price" min="0" step="0.01" value="<?= htmlspecialchars($booking['total_price']) ?>" readonly><br><br>

    <button type="submit">Update Booking</button>
</form>

<script>
// Auto calculate total price
document.addEventListener("DOMContentLoaded", function() {
    const ticketType = document.getElementById("ticket_type");
    const ticketQty = document.getElementById("ticket_qty");
    const totalPrice = document.getElementById("total_price");

    function calculateTotal() {
        let pricePerTicket = 0;
        if (ticketType.value === "normal") pricePerTicket = 14;
        if (ticketType.value === "premium") pricePerTicket = 21;
        if (ticketType.value === "vip") pricePerTicket = 32;

        let qty = parseInt(ticketQty.value) || 0;
        totalPrice.value = pricePerTicket * qty;
    }

    ticketType.addEventListener("change", calculateTotal);
    ticketQty.addEventListener("input", calculateTotal);

    calculateTotal(); // run once on page load
});
</script>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f4f6f9;
    padding: 40px;
}
h2 {
    text-align: center;
    margin-bottom: 30px;
}
form {
    max-width: 400px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
label {
    font-weight: 600;
}
input, select {
    width: 100%;
    padding: 8px;
    margin-top: 6px;
    margin-bottom: 18px;
    border-radius: 4px;
    border: 1px solid #ccc;
}
button {
    background-color: #007bff;
    border: none;
    padding: 12px;
    color: white;
    font-weight: bold;
    width: 100%;
    cursor: pointer;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}
button:hover {
    background-color: #0056b3;
}
</style>
