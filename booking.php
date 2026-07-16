<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Movie Ticket Booking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <script>
    function calculateTotal() {
      const ticketType = document.getElementById("ticketType").value;
      const tickets = parseInt(document.getElementById("tickets").value) || 0;

      let pricePerTicket = 0;

      if (ticketType === "normal") pricePerTicket = 14;
      else if (ticketType === "premium") pricePerTicket = 21;
      else if (ticketType === "vip") pricePerTicket = 32;

      const total = pricePerTicket * tickets;
      document.getElementById("totalPrice").value = total + "$";
    }

    function handleSubmit(event) {
      event.preventDefault();
      alert("Your booking is confirmed!");
      window.location.href = "index.php"; // change to your homepage file
    }
  </script>
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
  <div class="card p-4 bg-secondary">
    <h2 class="text-center mb-4">Book Your Ticket</h2>
    <form onsubmit="handleSubmit(event)">
      <div class="mb-3">
        <label for="movie" class="form-label">Select Movie</label>
        <select class="form-select" id="movie" required>
          <option value="">Choose a movie</option>
          <option value="Avengers">Avengers</option>
          <option value="Inception">Inception</option>
          <option value="Interstellar">Interstellar</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="date" class="form-label">Select Date</label>
        <input type="date" class="form-control" id="date" required>
      </div>

      <div class="mb-3">
        <label for="time" class="form-label">Select Time</label>
        <input type="time" class="form-control" id="time" required>
      </div>

      <div class="mb-3">
        <label for="ticketType" class="form-label">Ticket Type</label>
        <select class="form-select" id="ticketType" onchange="calculateTotal()" required>
          <option value="">Select Type</option>
          <option value="normal">Normal - 14 $</option>
          <option value="premium">Premium - 21 $</option>
          <option value="vip">VIP - 32 $</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="tickets" class="form-label">Number of Tickets</label>
        <input type="number" class="form-control" id="tickets" min="1" max="10" oninput="calculateTotal()" required>
      </div>

      <div class="mb-3">
        <label for="totalPrice" class="form-label">Total Price</label>
        <input type="text" class="form-control" id="totalPrice" readonly>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-warning">Book Now</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
