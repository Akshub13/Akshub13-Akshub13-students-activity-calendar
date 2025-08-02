<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color:rgb(197, 203, 209);
        }
        body::before {
            content: "";
            position: fixed; 
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('https://wallpaperaccess.com/full/16692.jpg'); 
            background-size: cover;
            background-position: center; 
            background-repeat: no-repeat; 
            filter: blur(4px); 
            z-index: -1;
        }
        h1, h3 {
            color: #343a40;
        }
        .container {
            margin-top: 50px;
            padding: 20px;
            background-color:rgba(255, 255, 255,0.7);
            rgba(255, 255, 255, 0.8)
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .btn-danger {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .form-control {
            width: 300px;
        }
        @media (max-width: 576px) {
            .form-control {
                width: 100%;
            }
        }
        .contact-us {
            background-color: #f7f7f7;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }
        .contact-us h3 {
            margin-top: 0;
        }
        .contact-us table {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center">Admin Panel</h1>
        <p class="text-center">Welcome to the Admin Panel</p>
        
        <button class="btn btn-danger" onclick="logout()">Logout</button>

        <form class="form-inline mb-4" method="POST" action="/search">
            <input class="form-control mr-2" type="text" placeholder="Search for Institute" name="search" required>
            <button class="btn btn-primary" type="submit">Search</button>
        </form>

        <div id="results" style="display: none;">
            <h3>Results</h3>
            <div class="row">
                <div class="col-md-6">
                    <h3>Events</h3>
                    <table class="table table-bordered" id="events-table">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <h3>Students</h3>
                    <table class="table table-bordered" id="students-table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="contact-us">
            <h3>Contact Us</h3>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Example data, replace with dynamic data -->
                    <tr>
                        <td>John Doe</td>
                        <td>john@example.com</td>
                        <td>Hello, I have a question about the events.</td>
                    </tr>
                    <tr>
                        <td>Jane Smith</td>
                        <td>jane@example.com</td>
                        <td>Can you provide more information about the events?</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function logout() {
           
            alert("Logging out...");
            
        }

        
        function displayResults(events, students) {
            const resultsDiv = document.getElementById('results');
            const eventsTableBody = document.getElementById('events-table').getElementsByTagName('tbody')[0];
            const studentsTableBody = document.getElementById('students-table').getElementsByTagName('tbody')[0];

           
            eventsTableBody.innerHTML
            = '';
            studentsTableBody.innerHTML = '';

            
            events.forEach(event => {
                const row = eventsTableBody.insertRow();
                row.insertCell(0).innerText = event.name;
                row.insertCell(1).innerText = event.date;
            });

           
            students.forEach(student => {
                const row = studentsTableBody.insertRow();
                row.insertCell(0).innerText = student.name;
            });

            
            resultsDiv.style.display = 'block';
        }

        
        document.querySelector('form').onsubmit = function(event) {
            event.preventDefault();
            const instituteName = event.target.search.value;

            
            if (instituteName.toLowerCase() === 'simmc') {
                const events = [
                    { name: 'SIMMC Annual Fest', date: '2024-01-15' },
                    { name: 'Tech Symposium', date: '2024-02-20' }
                ];
                const students = [
                    { name: 'Alice Johnson' },
                    { name: 'Bob Smith' }
                ];
                displayResults(events, students);
            } else {
                alert('Institute not found');
            }
        };
    </script>
</body>
</html>