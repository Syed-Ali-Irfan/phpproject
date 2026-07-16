<?php 
session_start(); 
if (!isset($_SESSION['user_id'])) header("Location: login.php"); 
?>

<form action="book_process.php" method="POST" class="booking-form">
    <h3>🎬 Book Your Movie Ticket</h3>

    <!-- Movie Selection -->
    <div class="mb-3">
      <select name="movie" class="form-control" required>
          <option value="">🎥 Select Movie</option>
          <option value="Avengers: Endgame">Avengers: Endgame</option>
          <option value="The Dark Knight">The Dark Knight</option>
          <option value="Interstellar">Interstellar</option>
          <option value="Inception">Inception</option>
        </select>
    </div>

    <!-- Date -->
    <div class="mb-3">
      <select name="date" class="form-control" required>
          <option value="">📅 Select Date</option>
          <option value="2025-10-01">1 Oct 2025</option>
          <option value="2025-10-02">2 Oct 2025</option>
          <option value="2025-10-03">3 Oct 2025</option>
          <option value="2025-10-04">4 Oct 2025</option>
          <option value="2025-10-05">5 Oct 2025</option>
      </select>
    </div>

    <!-- Time -->
    <div class="mb-3">
      <select name="time" class="form-control" required>
          <option value="">⏰ Select Time</option>
          <option value="12:00">12:00 PM</option>
          <option value="15:00">3:00 PM</option>
          <option value="18:00">6:00 PM</option>
          <option value="21:00">9:00 PM</option>
      </select>
    </div>

    <!-- Ticket Type -->
    <div class="mb-3">
      <select name="ticket_type" class="form-control" required>
        <option value="">🎟 Select Ticket Type</option>
        <option value="normal">Normal - $14</option>
        <option value="premium">Premium - $21</option>
        <option value="vip">VIP - $32</option>
      </select>
    </div>

    <!-- Ticket Quantity -->
    <div class="mb-3">
      <input type="number" name="ticket_qty" class="form-control" min="1" max="10" placeholder="👥 Number of Tickets" required>
    </div>

    <!-- Seat Selection -->
    <div class="mb-3 seat-selection">
      <label>🪑 Choose Your Seat (optional)</label>
      <div class="seat-grid">
        <?php 
          $rows = range('A', 'E'); 
          $cols = range(1, 8);     
          foreach($rows as $row) {
            foreach($cols as $col) {
              $seat = $row.$col;
              echo "<label class='seat'>
                      <input type='checkbox' name='seat[]' value='$seat'>
                      <span>$seat</span>
                    </label>";
            }
          }
        ?>
      </div>
      <small style="color:gray;">*If you don’t pick a seat, a random one will be assigned</small>
    </div>

    <button type="submit" class="btn-book">Confirm Booking</button>
</form>

<style>
  body {
    background: url('https://images.unsplash.com/photo-1524985069026-dd778a71c7b4?auto=format&fit=crop&w=1920&q=80') no-repeat center center/cover;
    height: 100vh;
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .booking-form {
    background: rgba(255, 255, 255, 0.96);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
    width: 100%;
    max-width: 550px;
    text-align: center;
  }

  .booking-form h3 {
    margin-bottom: 30px;
    color: #222;
    font-weight: bold;
    font-size: 26px;
  }

  .form-control {
    border-radius: 10px;
    height: 55px;
    font-size: 17px;
    padding: 10px 15px;
    border: 1px solid #ccc;
    width: 100%;
    margin-bottom: 18px;
    transition: 0.3s ease;
  }

  .form-control:focus {
    border-color: #ff4b2b;
    box-shadow: 0 0 0 3px rgba(255,75,43,0.25);
    outline: none;
  }

  /* Seat grid */
  .seat-grid {
    display: grid;
    grid-template-columns: repeat(8, 1fr);
    gap: 8px;
    margin: 20px 0;
  }

  .seat {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f0f0;
    border-radius: 6px;
    cursor: pointer;
    padding: 8px;
    font-size: 15px;
    transition: 0.3s ease;
  }

  .seat:hover {
    background: #007bff;
    color: #fff;
  }

  .seat input {
    display: none;
  }

  .seat input:checked + span {
    background: #28a745;
    color: white;
    display: inline-block;
    padding: 5px 8px;
    border-radius: 5px;
  }

  .btn-book {
    display: inline-block;
    background: linear-gradient(135deg, #ff4b2b, #ff416c);
    color: white;
    height: 55px;
    font-size: 19px;
    font-weight: 600;
    border: none;
    border-radius: 14px;
    transition: 0.3s ease;
    cursor: pointer;
    width: 100%;
  }

  .btn-book:hover {
    background: linear-gradient(135deg, #e03e24, #e0355f);
  }
</style>
