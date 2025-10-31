@extends('layouts.app')
@section('constant')
<style>
body {
     font-family: 'Poppins', sans-serif;
}

/* Transcript card */
.transcript {
     width: 800px;
    margin: 20px auto;
    padding: 30px;
    
    position: relative;
    background: white; /* card background */
     border: 4px double #0b5e3b; /* outer dark green double border */
    padding: 20px;
    position: relative;
    background: white;
    box-shadow: 0 0 6px rgba(0,0,0,0.2);
      content: "";
    
    
}

/* Watermark */
.transcript::before {
    content: '';
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    width: 300px;
    height: 300px;
    background: url('{{ asset("images/favicon.png") }}') no-repeat center;
    background-size: contain;
    opacity: 0.08;
    pointer-events: none;
    z-index: 0;
}

/* Content above watermark */
.transcript > * { position: relative; z-index: 1; }

/* Roll number top-left */
.roll-number {
    position: absolute;
    top: 20px;
    left: 20px;
    font-weight: bold;
    font-size: 16px;
    z-index: 2;
}

.header { text-align: center; margin-bottom: 20px; }

.info-grid {
    display: flex;
    justify-content: space-between;
    margin: 15px 0;
    font-size: 15px;
    line-height: 1.3;
    
}
.info-grid div { width: 48%; text-align: left; }

table { width: 100%; border-collapse: collapse; margin-top: 20px; }
table th, table td { border: 1px solid #000; padding: 6px; font-size: 14px; text-align: center; }
table th { background: #f1f1f1; }
/* Subjects left align */
table td:nth-child(2) { text-align: left; }
table td:nth-child(1),
table td:nth-child(3),
table td:nth-child(4),
table th:nth-child(1) { text-align: center; }

.summary { margin-top: 15px; font-size: 14px; line-height: 1.6; }
.footer { margin-top: 20px; display: flex; justify-content: space-between; font-size: 13px; }
.website-url { text-align: center; margin-top: 15px; font-size: 14px; font-weight: bold; }

.hidden { display: none; }

.search-box { text-align: center; margin-bottom: 30px; }
.search-box input { padding: 10px; width: 200px; font-size: 16px; }
.search-box button {
    padding: 10px 25px;
    background: #1e3d7b;
    color: white;
    border: none;
    cursor: pointer;
}

#downloadBtn {
    display: none;
    margin: 20px auto;
    padding: 10px 25px;
    background: #1e3d7b;
    color: white;
    border: none;
    cursor: pointer;
}

/* Photo container */
.photo-container {
    position: absolute;
    top: 320px;  /* thoda upar kiya */
    right: 40px;
    text-align: center;
    z-index: 2;
}
.photo-container .photo {
    border: 1px solid #000;
    width: 130px;   /* pehle 50px tha, ab bada */
    height: 150px;  /* pehle 50px tha, ab bada */
    background: #eee;
    background-size: cover;
    background-position: center;
}
.website-url { 
    text-align: center; 
    margin-bottom: 5px;  /* pehle 15px tha, ab thoda upar */
    font-size: 14px; 
    font-weight: bold; 
}

/* Year Display Style */
.year-display {
    text-align: left;
    font-size: 18px;
    font-weight: bold;
    color: #1e3d7b;
    text-transform: uppercase;
    margin: 15px 0 10px 0;
    border-bottom: 2px solid #1e3d7b;
    padding-bottom: 5px;
}

@media(max-width:768px){
    .transcript { width: 95%; padding: 20px; }
    .photo-container { top: auto; right: 10px; }
    .photo-container .photo { width: 40px; height: 40px; }
    .info-grid { flex-direction: column; }
    .info-grid div { width: 100%; margin-bottom: 10px; }
}
</style>

<div class="search-box">
    <h3>Enter Roll Number</h3>
    <input type="text" id="rollInput" placeholder="Enter Roll Number">
    <button id="searchBtn">Search</button>
</div>

<div class="transcript hidden" id="resultCard">

    <!-- Roll Number -->
    <div class="roll-number" id="rollNumberDisplay"></div>

    <div class="header">
        <img src="{{ asset('images/main.png') }}" alt="Logo" style="width: 600px;" class="img-fluid">
    </div>

    <!-- Photo -->
    <div class="photo-container">
        <div class="photo" id="studentPhoto"></div>
    </div>

    <div class="info-grid">
        <div>
            <p><strong>Name:</strong> <span id="stuName"></span></p>
            <p><strong>Father's Name:</strong> <span id="fatherName"></span></p>
            <p><strong>Reg No:</strong> <span id="regNo"></span></p>
            <p><strong>Session:</strong> <span id="session"></span></p>
            <p><strong>Diploma:</strong> <span id="diploma"></span></p>
            <p><strong>Conduct at:</strong> <span id="conduct"></span></p>
        </div>
    </div>

    <!-- YEAR DISPLAY - Subjects table ke upar -->
    <div class="year-display" id="yearDisplay"></div>

    <table>
        <thead>
            <tr>
                <th>S.No</th>
                <th>Subjects</th>
                <th>Total Marks</th>
                <th>Marks Obtained</th>
            </tr>
        </thead>
        <tbody id="subjectsTable"></tbody>
    </table>

    <div class="summary">
        <div><strong>Total Marks Obtained:</strong> <span id="totalObt"></span></div>
        <div><strong>Total Marks:</strong> <span id="totalMarks"></span></div>
        <div><strong>Percentage:</strong> <span id="percentage"></span>%</div>
        <div><strong>Grade:</strong> <span id="grade"></span></div>
        <div><strong>Date Issue:</strong> <span id="dateIssue"></span></div>
    </div>

    <div class="footer">
        <div class="signature">
            <hr>
            <p>Controller (EXAM)</p>
        </div>
        <div class="verified">
            <hr>
            <p>Verified<br>Board of Trade & Technical Education</p>
        </div>
    </div>

    <div class="website-url">www.example.com</div>
</div>

<button id="downloadBtn">Download Result</button>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
document.getElementById('searchBtn').addEventListener('click', function() {
    const roll = document.getElementById('rollInput').value.trim();
    if(!roll){ alert('Please enter Roll Number'); return; }

    fetch(`/search-result/${roll}`)
    .then(res => res.json())
    .then(data => {
        if(!data.success){ alert(data.msg); return; }

        const student = data.student;
        const resultCard = document.getElementById('resultCard');

        // Show card
        resultCard.classList.remove('hidden');

        // Roll Number - CORRECT CODE
        document.getElementById('rollNumberDisplay').textContent = 'Roll No: ' + student.roll_no;

        // Student info
        document.getElementById('stuName').textContent = student.name;
        document.getElementById('fatherName').textContent = student.father_name;
        document.getElementById('regNo').textContent = student.reg_no;
        document.getElementById('session').textContent = student.session;
        document.getElementById('diploma').textContent = student.diploma;
        document.getElementById('conduct').textContent = student.conduct_at;

        // YEAR DISPLAY
        if(student.year) {
            let yearText = student.year.replace('_', ' ').toUpperCase();
            document.getElementById('yearDisplay').textContent = yearText + ' RESULT';
        }

        // Photo
        document.getElementById('studentPhoto').style.backgroundImage = `url('/images/${student.photo}')`;

        // Subjects table with S.No
        let tableHTML = '';
        student.subjects.forEach((s, index) => {
            tableHTML += `<tr>
                <td>${index + 1}</td>
                <td>${s.name}</td>
                <td>${s.max}</td>
                <td>${s.obtained}</td>
            </tr>`;
        });
        document.getElementById('subjectsTable').innerHTML = tableHTML;

        // Summary
        document.getElementById('totalObt').textContent = student.total_obt;
        document.getElementById('totalMarks').textContent = student.total_marks;
        document.getElementById('percentage').textContent = student.percentage;
        document.getElementById('grade').textContent = student.grade;
        document.getElementById('dateIssue').textContent = student.issue_date;

        // Show download button
        document.getElementById('downloadBtn').style.display = 'block';
    })
    .catch(err => console.error(err));
});

// Download card
document.getElementById('downloadBtn').addEventListener('click', function() {
    const roll = document.getElementById('rollInput').value.trim();
    html2canvas(document.getElementById('resultCard')).then(canvas => {
        const link = document.createElement('a');
        link.download = `result-${roll}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    });
});
</script>
@endsection