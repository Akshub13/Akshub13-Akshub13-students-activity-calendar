<?php
include("connection.php");
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['ins'])) {
    header("location:index.php");
}

// Fetch institute details using the session's institute ID
// $n = "SELECT * FROM institute WHERE i_id = $_SESSION[ins]";
// $e = mysqli_query($conn, $n);
// $e1 = mysqli_fetch_array($e);

$name = "SELECT i_name FROM institute WHERE i_id = $_SESSION[ins]";
$res = mysqli_query($conn, $name);
$show = mysqli_fetch_array($res);

$address = "SELECT i_address FROM institute WHERE i_id = $_SESSION[ins]";
$exe= mysqli_query($conn, $address);
$dis = mysqli_fetch_array($exe);


$n1 = "SELECT count(*) AS student_count FROM student WHERE i_id = $_SESSION[ins]";
$e1 = mysqli_query($conn, $n1);
if ($e1->num_rows > 0) {
    $row = $e1->fetch_assoc();
    $student_count = $row['student_count'];
}

$q = "SELECT count(*) AS event_count FROM event WHERE i_id = $_SESSION[ins]";
$r = mysqli_query($conn, $q);
if ($r->num_rows > 0) {
    $row = $r->fetch_assoc();
    $event_count = $row['event_count'];
}

$today = date('Y-m-d');  // Format: 2024-12-14
$today_event = "SELECT * FROM event WHERE e_date = '$today' AND i_id = $_SESSION[ins]";
$x=mysqli_query($conn,$today_event);

$currentMonth = date('m');
$currentYear = date('Y');   
$query = "SELECT * FROM event WHERE MONTH(e_date) = $currentMonth AND YEAR(e_date) = $currentYear and e_date<$today and i_id = $_SESSION[ins]";
$result=mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Institute Calendar</title>
  <link rel="stylesheet" href="institute.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <!-- FullCalendar -->
  <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        selectable: true,  // Enable day selection
        events: function(info, successCallback, failureCallback) {
            // Fetch events from the backend
            fetch('fetchEvent.php')
                .then(response => response.json())
                .then(events => successCallback(events))
                .catch(error => failureCallback(error));
        },
        select: function(info) {
            // Prompt user for event details
            showAddEventDialog(info.startStr);
        },
        eventClick: function(info) {
            // Open the dialog for editing the event
            showEditEventDialog(info.event);
        }
    });

    calendar.render();

    function showAddEventDialog(startDate) {
        Swal.fire({
            title: 'Add Event',
            html: `
                <label for="eventName" class="label">Event Name:</label>
                <input id="eventName"  placeholder="Event Name" name="name" class="input" required><br><br>
                <label for="eventDescription" class="label">Description:</label>
                <textarea id="eventDescription" placeholder="Event Description" name="description" class="input" required></textarea><br><br>
                <label for="eventDate" class="label">Event Date:</label>
                <input id="eventDate" type="date" value="${startDate}" name="date" class="input" required><br><br>
                <label for="eventTime" class="label">Event Time:</label>
                <input id="eventTime"  type="time" name="time" class="input" required>
            `,
            focusConfirm: false,
            showCancelButton: true,
            cancelButtonText: 'Close',
            preConfirm: () => {
                const name = document.getElementById('eventName').value;
                const description = document.getElementById('eventDescription').value;
                const date = document.getElementById('eventDate').value;
                const time = document.getElementById('eventTime').value;

                // Check if fields are filled
                if (!name || !description || !date || !time) {
                    Swal.showValidationMessage('Please fill in all fields');
                    return false;
                }

                // Send the event data to the server for insertion
                const eventData = {
                    name: name,
                    description: description,
                    date: date,
                    time: time
                };

                return fetch('insert_event.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(eventData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Event Added!', '', 'success');
                        calendar.addEvent({
                            title: name,
                            description: description,
                            start: `${date}T${time}`,
                            allDay: false
                        });
                    } else {
                        Swal.fire('Error!', data.error || 'Event could not be saved.', 'error');
                    }
                })
                .catch(error => {
                    Swal.fire('Error!', 'Event could not be saved.', 'error');
                    console.error(error);
                });
            }
        });
    }

    function showEditEventDialog(event) {
    Swal.fire({
        title: 'Edit Event',
        html: `
            <label for="editEventName" class="label">Event Name:</label>
            <input id="editEventName" class="input" value="${event.title}" required><br><br>
            <label for="editEventDescription" class="label">Description:</label>
            <textarea id="editEventDescription" class="input">${event.extendedProps.description}</textarea><br><br>
            <label for="editEventDate" class="label">Event Date:</label>
            <input id="editEventDate" class="input" type="date" value="${event.start.toISOString().split('T')[0]}" required><br><br>
            <label for="editEventTime" class="label">Event Time:</label>
            <input id="editEventTime" class="input" type="time" value="${event.start.toTimeString().slice(0, 5)}" required>
        `,
        focusConfirm: false,
        showCancelButton: true,
        cancelButtonText: 'Close',
        preConfirm: () => {
            const name = document.getElementById('editEventName').value;
            const description = document.getElementById('editEventDescription').value;
            const date = document.getElementById('editEventDate').value;
            const time = document.getElementById('editEventTime').value;

            // Check if fields are filled
            if (!name || !description || !date || !time) {
                Swal.showValidationMessage('Please fill in all fields');
                return false;
            }

            // Send the updated event data to the server for update
            const eventData = {
                id: event.id,  // Event ID
                name: name,
                description: description,
                date: date,
                time: time
            };

            return fetch('edit_event.php', {  // Change to your update endpoint
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(eventData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Event Updated!', '', 'success');
                    // Update the event on the calendar
                    event.setProp('title', name);
                    event.setExtendedProp('description', description);
                    event.setStart(`${date}T${time}`);
                } else {
                    Swal.fire('Error!', data.error || 'Event could not be updated.', 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error!', 'Event could not be updated.', 'error');
                console.error(error);
            });
        }
    });
}

});

  </script>
</head>
<body class="flex justify-center items-center min-h-screen" style="background-image:url('institutebg.jpeg');backdrop-filter: blur(10px);">
  <div class="bg-white w-full max-w-6xl p-8 rounded-lg shadow-lg" style="background-color: rgba(255, 255, 255, 0.5);">
   <div class="flex justify-between items-center mb-6">
    <div class="text-xl font-bold">
     Student Activity Calender
    </div>

    <div class="text-xl font-bold">
     <a href="i_logout.php">LOGOUT</a>
    </div>
    
   </div>
   <div class="flex justify-between items-center mb-6" style="background:black;color:white;border-radius:15px;padding:10px">
    <div class="flex items-center">
     <div>
      <div class="text-lg font-bold">
       👋 <?php echo $show['i_name'];?>
      </div>
     </div>
    </div>
    <div class="flex items-center space-x-4">
     <div class="text-gray-500" style="font:bold;color:white;">
      <?php echo $dis['i_address'];?>
     </div>
     <div class="text-gray-500" style="font:bold;color:white">
     <?php $current_day = date('l')."\n"; echo $current_day; echo date("d-m-y");?>
     </div>
    </div>
   </div>
   <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6" style="display:flex">
    <div class="bg-white p-4 rounded-lg shadow" style="width:250px">
     <div class="text-gray-500">
      Total Students 
     </div>
     <div class="text-2xl font-bold">
      <?php echo $student_count?>
     </div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow" style="width:250px">
     <div class="text-gray-500">
      Total Events
     </div>
     <div class="text-2xl font-bold">
     <?php echo $event_count?>
     </div>
    </div>
    <a href="ins_all_events.php">
    <div class="bg-white p-4 rounded-lg shadow" style="width:250px">
     <div class="text-gray-500">
      Create Report 
     </div>
     <div class="text-2xl font-bold">
     <span style="visibility:hidden"><?php echo $event_count?></span>
     </div>
    </div>
    </a>
    <a href="ins_events.php">
    <div class="bg-white p-4 rounded-lg shadow" style="width:250px">
     <div class="text-gray-500">
      All Events 
     </div>
     <div class="text-2xl font-bold">
     <span style="visibility:hidden"><?php echo $event_count?></span>
     </div>
    </div>
    </a>
   </div>
   
   <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white p-4 rounded-lg shadow">
     <div class="text-lg font-bold mb-4">
      Add Event
     </div>
     <div id="calendar"></div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow">
     <div class="text-lg font-bold mb-4">
      Today's Events
     </div>
     <div>
     <?php if ($x->num_rows > 0) {
            // Start the table
            echo "<table border='1' cellpadding='5' cellspacing='0' class='min-w-full bg-white border border-gray-300'>";
            echo "<thead><tr class='bg-gray-100 text-left'>
            <th class='px-4 py-2 font-semibold text-sm text-gray-700'>Event Name</th>
            <th class='px-4 py-2 font-semibold text-sm text-gray-700'>Description</th>
            <th class='px-4 py-2 font-semibold text-sm text-gray-700'>Date</th>
            <th class='px-4 py-2 font-semibold text-sm text-gray-700'>Time</th>
            </tr></thead>";
            echo "<tbody>";

            // Output each event in a table row
            while ($row = $x->fetch_assoc()) {
                echo "<tr>";
                echo "<td class=px-4 py-2 border-b>" . htmlspecialchars($row['e_name']) . "</td>";
                echo "<td class=px-4 py-2 border-b+>" . htmlspecialchars($row['e_desc']) . "</td>";
                echo "<td class=px-4 py-2 border-b>" . htmlspecialchars($row['e_date']) . "</td>";
                echo "<td class=px-4 py-2 border-b>" . htmlspecialchars($row['e_time']) . "</td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
        }
        else {
            echo "<p>No events for today.</p>";
        }?>
    </div>
    </div>
   </div>
   
   <div class="mb-6">
    <div class="text-lg font-bold mb-4">
     Upcoming Events
    </div>
    <div style="display:flex;">
    <?php if ($result->num_rows > 0) {
        // Loop through each event and display it
        while ($row = $result->fetch_assoc()) {
            ?>
            <div class="bg-white p-4 rounded-lg shadow" style="margin-right:10px">
                <div class="font-bold">
                    <?php echo htmlspecialchars($row['e_name']); ?>
                </div>
                <div class="text-gray-500">
                    <!-- Format the date to DD/MM/YYYY -->
                    <?php 
                        echo date('d/m/Y', strtotime($row['e_date'])); 
                    ?>
                </div>
                <div class="flex justify-between items-center mt-4">
                    <div class="text-gray-500">
                        <!-- Format the time to hh:mm AM/PM -->
                        <?php
                            echo date('g:i A', strtotime($row['e_time']));
                        ?>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<p>No upcoming events found for the current month.</p>";
    }
    ?>
    </div>
</div>
   </div>
  </div>
 </body>
</html>
