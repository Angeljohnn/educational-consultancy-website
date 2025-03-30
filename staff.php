
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduGuide - Staff Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
        }

        .add-btn {
            display: block;
            width: 150px;
            padding: 10px;
            margin: 20px auto;
            background-color: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
        }

        .add-btn:hover {
            background-color: #27ae60;
        }

        .staff-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .staff-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 250px;
            text-align: center;
            position: relative;
        }

        .staff-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
        }

        .staff-card h3 {
            margin: 10px 0 5px;
            color: #34495e;
        }

        .staff-card p {
            margin: 5px 0;
            color: #7f8c8d;
            font-size: 14px;
        }

        .actions {
            margin-top: 10px;
        }

        .actions button {
            padding: 8px 12px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .remove-btn {
            background-color: #e74c3c;
            color: white;
        }

        .remove-btn:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<h1>Staff Management</h1>

<button class="add-btn" onclick="addNewStaff()">Add New Staff</button>

<div class="staff-container">
    <!-- Staff Cards -->
    <div class="staff-card">
        <img src="C:\Users\angel\Downloads\s1.jpg" alt="Staff Photo">
        <h3>Taniya Liz</h3>
        <p>Country: Germany</p>
        <p>Phone: 9967335209</p>
        <p>Languages: English, Spanish,German</p>
        <p>Age: 28</p>
        <p>Qualification: MBA</p>
        <div class="actions">
            <button class="remove-btn" onclick="removeStaff(1)">Remove</button>
        </div>
    </div>

    <!-- Repeat similar staff cards for other staff members -->
    
    <!-- Example for other staff members -->
    <div class="staff-card">
        <img src="C:\Users\angel\Downloads\s2.jpg" alt="Staff Photo">
        <h3>Jane Smith</h3>
        <p>Country: Ireland</p>
        <p>Phone: 7510212913</p>
        <p>Languages: English, French,Irish</p>
        <p>Age: 30</p>
        <p>Qualification: PhD</p>
        <div class="actions">
            <button class="remove-btn" onclick="removeStaff(2)">Remove</button>
        </div>
    </div>
    <div class="staff-card">
        <img src="C:\Users\angel\Downloads\s5.jpg" alt="Staff Photo">
        <h3>Michael Johnson</h3>
        <p>Country:Australia</p>
        <p>Phone: 9877233011</p>
        <p>Languages: English</p>
        <p>Age: 38</p>
        <p>Qualification: BSc Computer Science</p>
        <div class="actions">
            <button class="remove-btn" onclick="removeStaff(3)">Remove</button>
        </div>
    </div>

    <div class="staff-card">
        <img src="C:\Users\angel\Downloads\s6.jpg" alt="Staff Photo">
        <h3>Linda Williams</h3>
        <p>Country: Australia</p>
        <p>Phone:8590347196</p>
        <p>Languages: English</p>
        <p>Age: 25</p>
        <p>Qualification: MEd</p>
        <div class="actions">
            <button class="remove-btn" onclick="removeStaff(4)">Remove</button>
        </div>
    </div>

    <div class="staff-card">
        <img src="C:\Users\angel\Downloads\s3.jpg" alt="Staff Photo">
        <h3>Maria Garcia</h3>
        <p>Country:Canada</p>
        <p>Phone:9048222542</p>
        <p>Languages: Hindi, English</p>
        <p>Age: 35</p>
        <p>Qualification: MSc Physics</p>
        <div class="actions">
            <button class="remove-btn" onclick="removeStaff(5)">Remove</button>
        </div>
    </div>

    <div class="staff-card">
        <img src="C:\Users\angel\Downloads\s7.jpg" alt="Staff Photo">
        <h3>Suzan S</h3>
        <p>Country: India</p>
        <p>Phone: 6778590342</p>
        <p>Languages: Spanish, English,Hindi</p>
        <p>Age: 29</p>
        <p>Qualification: MSc Business Management</p>
        <div class="actions">
            <button class="remove-btn" onclick="removeStaff(6)">Remove</button>
        </div>
    </div>

    <div class="staff-card">
        <img src="C:\Users\angel\Downloads\s8.jpg" alt="Staff Photo">
        <h3>Hanna Sharma</h3>
        <p>Country: India</p>
        <p>Phone: 9947708578</p>
        <p>Languages: German, English,Hindi</p>
        <p>Age: 38</p>
        <p>Qualification: PhD Engineering</p>
        <div class="actions">
            <button class="remove-btn" onclick="removeStaff(7)">Remove</button>
        </div>
    </div>

    <div class="staff-card">
        <img src="C:\Users\angel\Downloads\s4.jpg" alt="Staff Photo">
        <h3>Tony Thomas</h3>
        <p>Country:Australia</p>
        <p>Phone:7856342001</p>
        <p>Languages: Korean, English</p>
        <p>Age: 40</p>
        <p>Qualification: BA English Literature</p>
        <div class="actions">
            <button class="remove-btn" onclick="removeStaff(8)">Remove</button>
        </div>
    </div>

    <div class="staff-card">
        <img src="C:\Users\angel\Downloads\s9.jpg" alt="Staff Photo">
        <h3>Jean Dupont</h3>
        <p>Country:Canada</p>
        <p>Phone: +33 555-6789</p>
        <p>Languages: French, English</p>
        <p>Age: 34</p>
        <p>Qualification: MSc Mathematics</p>
        <div class="actions">
            <button class="remove-btn" onclick="removeStaff(9)">Remove</button>
        </div>
    </div>

    <div class="staff-card">
        <img src="C:\Users\angel\Downloads\s10.jpg" alt="Staff Photo">
        <h3>Jestin</h3>
        <p>Country: India</p>
        <p>Phone: +81 555-1234</p>
        <p>Languages: Japanese, English,Hindi,Korean</p>
        <p>Age: 50</p>
        <p>Qualification: MSc Computer Science</p>
        <div class="actions">
            <button class="remove-btn" onclick="removeStaff(10)">Remove</button>
        </div>
    </div>
</div>
    
</div>

<script>
    function removeStaff(staffId) {
        if (confirm("Are you sure you want to remove this staff member?")) {
            alert("Staff member with ID: " + staffId + " removed.");
            // Implement the logic for removing staff details here
        }
    }

    function addNewStaff() {
        let name = prompt("Enter the new staff member's name:");
        let country = prompt("Enter the country:");
        let phone = prompt("Enter the phone number:");
        let languages = prompt("Enter the languages known:");
        let age = prompt("Enter the age:");
        let qualification = prompt("Enter the qualification:");

        if (name && country && phone && languages && age && qualification) {
            alert("New staff member added: " + name);
            // Implement the logic to add the new staff member here
        } else {
            alert("Please fill in all the details.");
        }
    }
</script>

</body>
</html>