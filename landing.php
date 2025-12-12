<?php
require_once __DIR__ . '/functions.php';
require_login();
$user = current_user();
$locations = [
  'Mamburao, Occidental Mindoro',
  'Abra, Occidental Mindoro',
  'Paluan, Occidental Mindoro',
  'San Jose, Occidental Mindoro',
  'Sablayan, Occidental Mindoro',
  'Sta. Cruz, Occidental Mindoro'
];
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>MambuRide — Professional Van Reservation</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: Inter, system-ui;
      background: #f4fef4;
      color: #0f172a;
    }

    .navbar-brand {
      font-weight: 700;
      letter-spacing: .4px;
    }

    .hero {
      background: linear-gradient(135deg, #2e7d32, #66bb6a);
      color: white;
      border-radius: 12px;
      padding: 28px;
    }

    .card-soft {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
      transition: 0.3s;
    }

    .card-soft:hover {
      transform: translateY(-5px);
    }

    .driver-card {
      background: white;
      border-radius: 15px;
      padding: 20px;
      border: 1px solid #e0e0e0;
      transition: 0.3s;
    }

    .driver-card.disabled {
      opacity: 0.55;
      transform: scale(.995);
    }

    .driver-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    }

    .muted-small {
      font-size: 0.85rem;
      color: #6b7280;
    }

    .location-pill {
      background: rgba(255, 255, 255, 0.2);
      padding: 6px 10px;
      border-radius: 999px;
      font-weight: 600;
      color: white;
    }

    .btn-green {
      background: #2e7d32;
      color: white;
      border: none;
    }

    .btn-green:hover {
      background: #256428;
      color: white;
    }

    .required {
      color: #dc2626;
    }

    #searchForm .flex-fill {
      flex: 1 1 auto;
      min-width: 120px;
    }

    #searchForm .min-w-150 {
      min-width: 150px;
    }

    #searchForm .min-w-160 {
      min-width: 160px;
    }

    #searchForm .min-w-120 {
      min-width: 120px;
    }

    #searchForm .min-w-80 {
      min-width: 80px;
    }
  </style>
</head>

<body>

  <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="landing.php">MambuRide</a>
      <div class="d-flex align-items-center">
        <div class="me-3 text-end">
          <div class="small muted-small">Signed in as</div>
          <div><strong><?= htmlspecialchars($user['name']) ?></strong></div>
        </div>
        <a href="booking_history.php" class="btn btn-outline-primary me-2">Bookings</a>
        <a href="settings.php" class="btn btn-outline-secondary me-2">Settings</a>
        <a href="logout.php" class="btn btn-danger">Sign Out</a>
      </div>
    </div>
  </nav>

  <div class="container py-5">
    <div class="hero mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="mb-1">Welcome back, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?></h3>
        <p class="mb-0">Plan your trip and reserve a seat. Payments are cash on arrival.</p>
      </div>
      <div class="text-end">
        <div class="muted-small">Today</div>
        <div class="location-pill" id="currentDate"><?= date('F j, Y') ?></div>
        <div class="mt-2 location-pill" id="currentLocation">Select route</div>
      </div>
    </div>

    <div class="card card-soft mb-4 fade-up">
      <h5 class="mb-3">Search Trips</h5>
      <form id="searchForm" class="d-flex flex-wrap align-items-end gap-2">

        <div class="flex-fill min-w-150">
          <label class="form-label">From <span class="required">*</span></label>
          <select name="from" id="from" class="form-select" required>
            <?php foreach ($locations as $loc): ?>
              <option value="<?= htmlspecialchars($loc) ?>"><?= htmlspecialchars($loc) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="flex-fill min-w-150">
          <label class="form-label">To <span class="required">*</span></label>
          <select name="to" id="to" class="form-select" required></select>
        </div>

        <div class="flex-fill min-w-120">
          <label class="form-label">Date <span class="required">*</span></label>
          <input type="date" name="date" id="date" class="form-control" required>
        </div>

        <div class="flex-fill min-w-160">
          <label class="form-label d-block">Trip</label>
          <div class="btn-group w-100" role="group" id="tripTypeBtn">
            <input type="radio" class="btn-check" name="trip_type" id="oneWay" value="one_way" autocomplete="off"
              checked>
            <label class="btn btn-outline-primary" for="oneWay">One Way</label>

            <input type="radio" class="btn-check" name="trip_type" id="roundTrip" value="round_trip" autocomplete="off">
            <label class="btn btn-outline-primary" for="roundTrip">Round Trip</label>
          </div>
        </div>

        <div class="flex-fill min-w-80">
          <label class="form-label">Pax</label>
          <input type="number" name="num_passengers" id="num_passengers" min="1" value="1" class="form-control"
            required>
        </div>

        <div class="flex-shrink-1">
          <button type="button" id="checkBtn" class="btn btn-green btn-lg w-100">Check Availability</button>
        </div>

      </form>
    </div>


    <div id="driversList" class="row gy-3"></div>
  </div>

  <!-- Reservation Modal -->
  <div class="modal fade" id="reserveModal" tabindex="-1">
    <div class="modal-dialog">
      <form id="reserveForm" class="modal-content p-4">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Reservation</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="driver_id" id="modal_driver_id">
          <div class="mb-2">
            <label class="form-label">Name</label>
            <input name="name" id="modal_name" class="form-control form-control-lg" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Email</label>
            <input name="email" id="modal_email" class="form-control form-control-lg" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Contact</label>
            <input name="contact" id="modal_contact" class="form-control form-control-lg" required>
          </div>
          <div class="row">
            <div class="col">
              <label class="form-label">From</label>
              <input name="from" id="modal_from" class="form-control" readonly>
            </div>
            <div class="col">
              <label class="form-label">To</label>
              <input name="to" id="modal_to" class="form-control" readonly>
            </div>
          </div>
          <div class="mb-2 mt-2">
            <label class="form-label">Date</label>
            <input name="date" id="modal_date" class="form-control" readonly>
          </div>
          <div class="mb-2">
            <label class="form-label">Passengers</label>
            <input name="num_passengers" id="modal_num_passengers" class="form-control" readonly>
          </div>
          <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" id="agree" name="agree" required>
            <label class="form-check-label">I agree to the <a href="#" data-bs-toggle="modal"
                data-bs-target="#termsModal">Terms & Conditions</a></label>
          </div>
          <p class="small mt-2"><strong>Payment:</strong> Cash only (pay driver on pickup)</p>
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button id="confirmReserve" type="submit" class="btn btn-green">Confirm Reservation</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Terms & Conditions Modal -->
  <div class="modal fade" id="termsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content p-4">
        <div class="modal-header">
          <h5 class="modal-title">Terms & Conditions</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" style="max-height:70vh; overflow-y:auto;">
          <pre style="white-space: pre-wrap; font-family:inherit;">
Welcome to MambuRide, a van reservation platform designed to help customers check van schedules, view available routes, and make legitimate van booking reservations for personal travel. This Website and System are provided solely for van transportation services, and for no other purpose. By accessing or using this Website, you agree to follow all the Terms and Conditions below. If you do not agree, please stop using the MambuRide system. MambuRide may update these Terms from time to time, and your continued use of the Website means you accept the updated Terms. 

USE OF THE WEBSITE
By using MambuRide, you confirm that:
- You are at least 18 years old.
- You have the legal right to create a booking.
- You will use this Website according to these Terms and Conditions.
- You will only make legitimate reservations for yourself or for someone you are authorized to book for.
- All information you provide (name, email, phone number, etc.) is true, current, and complete.
- You will protect your account information and be responsible for all activities done under your account.
- MambuRide has the right to deny access to anyone for violations of these Terms.

IMPORTANT POINTS
MambuRide does not own or operate any vans. We only serve as a van reservation and scheduling platform.
MambuRide’s responsibilities are LIMITED to:
- Showing available van routes, time schedules, and van drivers/operators.
- Providing a booking ticket/confirmation for your chosen van schedule.
- Assisting with rebooking or cancellation only if allowed by the van driver/operator.
- Providing basic customer support for general concerns.

MambuRide is NOT responsible for:
- Van delays, late arrivals, or early departures
- Driver behavior or competence
- Van condition or cleanliness
- Seat comfort or seating arrangements
- Van cancellations due to traffic, weather, or mechanical issues
- Lost or damaged baggage
- Errors caused by incorrect details entered by the user
- Changes in van route or pickup/drop-off points
- Your failure to arrive on time at the correct pickup point
Departure and arrival times may change due to unavoidable factors such as traffic or vehicle issues.

PAYMENT POLICY (CASH ONLY)
MambuRide bookings are CASH PAYMENT ONLY. Payment is made directly to the van driver at pickup time. MambuRide does NOT collect online payments and is NOT responsible for any payment-related disputes between the passenger and the van operator.

REFUND & CANCELLATION POLICY
Refunds may be provided only if allowed by the van operator, and only in cases where:
- The van trip is cancelled by the driver/operator.
- You were not allowed to board for reasons not caused by your own policy violations.
- The operator agrees that your case qualifies for refund or rebooking.

Refunds are NOT provided when:
- You arrived late or at the wrong pickup location
- You gave incorrect contact details
- You violated travel rules
- You decided not to travel for personal reasons

COMMUNICATION POLICY
By using MambuRide, you agree that:
- MambuRide may send booking confirmations, reminders, updates, or trip notices through SMS or email.
- You are responsible for entering the correct phone number and email.
- Delayed or failed notifications due to poor signal or incorrect contact information are not the responsibility of MambuRide.
- You agree not to hold MambuRide liable for delayed or undelivered notifications.

LIMITATION OF LIABILITY
You understand and agree that:
- MambuRide only acts as a booking platform between you and the van operator.
- MambuRide is NOT responsible for anything related to the actual travel service, including travel delays, accidents, or lost belongings.
- All travel information (routes, times, availability) is provided by the driver/operator, and MambuRide is not liable for inaccuracies.
- MambuRide is not liable for any damages including missed trips, lost items, late or delayed vans, change of vehicle or seating, or any inconvenience during travel.
- Maximum liability of MambuRide is limited to the value of your reservation processing (which is ₱0, since payment is cash only).
          </pre>
        </div>
        <div class="modal-footer">
          <button class="btn btn-green" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Booking Confirmation Modal -->
  <div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content p-4">
        <div class="modal-header">
          <h5 class="modal-title">Booking Confirmed</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="confirmModalBody"></div>
        <div class="modal-footer">
          <button class="btn btn-green" data-bs-dismiss="modal">OK</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const user = <?= json_encode($user ?: null) ?>;
    const locations = <?= json_encode($locations) ?>;

    document.addEventListener('DOMContentLoaded', () => {
      const fromSel = document.getElementById('from');
      const toSel = document.getElementById('to');
      const dateElem = document.getElementById('date');
      const currentDateElem = document.getElementById('currentDate');
      const currentLocationElem = document.getElementById('currentLocation');
      const checkBtn = document.getElementById('checkBtn');
      const driversList = document.getElementById('driversList');
      const reserveModal = new bootstrap.Modal(document.getElementById('reserveModal'));
      const reserveForm = document.getElementById('reserveForm');
      const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
      const confirmModalBody = document.getElementById('confirmModalBody');

      if (user) {
        document.getElementById('modal_name').value = user.name;
        document.getElementById('modal_email').value = user.email;
        document.getElementById('modal_contact').value = user.contact_number || '';
      }

      function syncToOptions() {
        const fromVal = fromSel.value;
        toSel.innerHTML = '';
        locations.forEach(loc => { if (loc !== fromVal) { const o = document.createElement('option'); o.value = o.textContent = loc; toSel.appendChild(o); } });
        currentLocationElem.textContent = fromSel.value + ' → ' + toSel.value;
      }

      fromSel.addEventListener('change', syncToOptions);
      toSel.addEventListener('change', () => currentLocationElem.textContent = fromSel.value + ' → ' + toSel.value);
      dateElem.addEventListener('change', () => {
        const d = new Date(dateElem.value + 'T00:00:00');
        currentDateElem.textContent = dateElem.value ? d.toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' }) : 'Select date';
      });

      syncToOptions();

      checkBtn.addEventListener('click', async () => {
        const tripType = document.querySelector('input[name="trip_type"]:checked').value;
        const data = { from: fromSel.value, to: toSel.value, date: dateElem.value, trip_type: tripType, num_passengers: document.getElementById('num_passengers').value };
        driversList.innerHTML = '<div class="text-center p-4">Checking availability...</div>';
        const res = await fetch('check_availability.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
        const json = await res.json();
        driversList.innerHTML = '';
        if (!json.success) { driversList.innerHTML = '<div class="alert alert-danger">' + json.message + '</div>'; return; }
        if (json.drivers.length === 0) { driversList.innerHTML = '<div class="alert alert-warning">No drivers found for the selected route/date.</div>'; return; }
        json.drivers.forEach(d => {
          const col = document.createElement('div'); col.className = 'col-md-6';
          col.innerHTML = `<div class="driver-card ${d.available ? '' : 'disabled'} p-3">
        <div class="d-flex justify-content-between">
          <div>
            <h5>${d.name} <small class="text-muted">(${d.plate_no})</small></h5>
            <div class="muted-small mb-2"><strong>Van:</strong> ${d.van_brand} • <strong>Time:</strong> ${d.start_time}${d.end_time ? ' — ' + d.end_time : ''}</div>
            <div class="mb-2"><strong>Route:</strong> ${d.route}</div>
            <div class="mb-2"><strong>Seats left:</strong> ${d.seats_left}</div>
            <div class="mb-2"><strong>Contact:</strong> ${d.contact}</div>
          </div>
          <div class="align-self-center">
            <button class="btn ${d.available ? 'btn-green' : 'btn-outline-danger disabled'} reserveBtn" data-driver='${JSON.stringify(d)}' ${d.available ? '' : 'disabled'}>Reserve</button>
          </div>
        </div>
      </div>`;
          driversList.appendChild(col);
        });

        document.querySelectorAll('.reserveBtn').forEach(btn => {
          btn.addEventListener('click', () => {
            const d = JSON.parse(btn.getAttribute('data-driver'));
            document.getElementById('modal_driver_id').value = d.id;
            document.getElementById('modal_from').value = fromSel.value;
            document.getElementById('modal_to').value = toSel.value;
            document.getElementById('modal_date').value = dateElem.value;
            document.getElementById('modal_num_passengers').value = document.getElementById('num_passengers').value;
            reserveModal.show();
          });
        });
      });

      reserveForm.addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(reserveForm);
        const res = await fetch('reserve.php', { method: 'POST', body: fd });
        const json = await res.json();
        if (json.success) {
          reserveModal.hide();
          confirmModalBody.innerHTML = `Booking confirmed! Reference: <strong>${json.booking_ref}</strong><br>Please pay cash to the driver on pickup.`;
          confirmModal.show();
          setTimeout(() => { window.location = 'booking_history.php'; }, 3000);
        } else { alert('Error: ' + json.message); }
      });
    });
  </script>
</body>

</html>