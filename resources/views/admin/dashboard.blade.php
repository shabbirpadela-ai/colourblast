@extends('admin.layouts.app')

@section('content')
<style>
    .statistics-details{
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
        gap: 20px;
        padding: 20px 0;
    }

    .home-tab .statistics-details .statistics-title {
        font-style: normal;
        font-weight: 500;
        font-size: 25px;
        line-height: unset;
        color: #4a4a4a;
        font-weight: 700;
        margin-bottom: 4px;
        text-align: center;
    }
    
    .top-box{
        padding: 20px 25px;
        background: #ffffff;
        filter: brightness(1.15);
        opacity: 0.9;
        border-radius: 10px;
        box-shadow: 0px 1px 7px 2px #adadad63;
    }
    
    .box-count {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 30px;
    }
    
    .box-count i{
        font-size: 30px;
        color: #000000;
    }
    
    .ac1 {
        display: grid;
        grid-template-columns: auto;
        gap: 20px;
    }
    
    .ac2{
       display: grid;
       grid-template-columns: 12fr 7fr;
       gap: 20px;
    }
    
     .ac3 {
        display: grid;
        grid-template-columns: auto;
        gap: 20px;
    }
    
    .ac4{
         display: grid;
         grid-template-columns: 1fr 1fr; 
         gap: 20px;
         align-items: stretch;
    }
           
    .left-column {
         display: grid;
         grid-template-rows: 0fr 1fr; 
         gap: 20px;
    }

    .card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 20px;
      margin-top: 20px;
    }
    
    p.statistics-title {
        font-size: 21px;
        font-weight: 500;
        text-align: center;
    }
    
    .tb-h {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    
    .tb-btn{
        text-align: right;
        position: relative;
        top: 5px;
        float: right;
    }
    
    .tb-btn button{
        background: #f8f8f8;
        color: #252525;
        border: 1px solid #bfbfbf;
        border-radius: 8px;
        padding: 5px 10px;
        transition: 0.2s ease;
    }
    
    .tb-btn button:hover{
        background: #e4e4e4;
    }

    input[type="text"] {
      margin-bottom: 10px;
      padding: 8px;
      width: 100%;
      max-width: 300px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    /*All over report table*/
    
    .aor-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }
    
    .aor-table tbody {
      display: block;
      max-height: 250px;
      overflow-y: auto;
      overflow-x: hidden;
    }
    
    .aor-table thead,
    .aor-table tbody{
        overflow-x: auto;
    }
    
    .aor-table thead, 
    .aor-table tbody tr {
      display: table;
      width: 100%;
      table-layout: fixed; 
    }
    
    .aor-table thead {
      background: #fff;
      position: sticky;
      top: 0;
      z-index: 1;
      border-bottom: 2px solid #eee;
    }
    
    .aor-table tbody::-webkit-scrollbar {
      width: 6px;
    }
    .aor-table tbody::-webkit-scrollbar-thumb {
      background: #ccc;
      border-radius: 3px;
    }

    .tb-h {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 10px;
    }
    
    .tb-h h2 { margin: 0; font-size: 20px; text-transform: capitalize;; }
    .tb-h button {
      background: #3b82f6;
      color: #fff;
      border: none;
      padding: 8px 14px;
      border-radius: 6px;
      cursor: pointer;
    }
    
    .tb-h input {
      padding: 8px 12px;
      border-radius: 6px;
      border: 1px solid #ddd;
      width: 220px;
    }
    
    #dashTable thead th {
      background: #f8f9fb !important;
      padding: 10px !important;
      cursor: pointer !important;
      position: relative !important;
      color: unset !important;
    }
    
    #dashTable tbody td {
      padding: 10px !important;
      border: 0 !important;
      border-top: 1px solid #f0f0f0 !important;
       font-size: 13px !important;
    }
    
    #dashTable th, 
    #dashTable td {
        border: 0 !important;
    }
    
    .sort-arrow {
      margin-left: 6px;
      display: inline-block;
      width: 0;
      height: 0;
      border-left: 4px solid transparent;
      border-right: 4px solid transparent;
      border-top: 6px solid #aaa;
      transition: transform 0.2s;
    }
    
    th.sorted-asc .sort-arrow {
      transform: rotate(180deg);
      border-top-color: #3b82f6;
    }
    
    th.sorted-desc .sort-arrow {
      border-top-color: #3b82f6;
    }
    
    .status {
      padding: 4px 8px;
      border-radius: 6px;
      font-weight: 500;
      font-size: 12px;
    }
    .status.active { background: #dcfce7; color: #166534; }
    .status.inactive { background: #f3f4f6;
           color: #991b1b; }
           

    /*Recent Activities*/

    .card h3 {
      margin-top: 0;
      margin-bottom: 15px;
      font-size: 18px;
      color: #333;
    }

    .activity-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .activity-header h3 {
      margin: 0;
      font-size: 20px;
      color: #333;
    }

    .filter-select {
      padding: 6px 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    .activity-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .activity-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 16px;
    }

    .dot {
     width: 5px;
     height: 40px;
     margin-top: 6px;
     background: #05abd7;
    }

    .activity-content {
      flex-grow: 1;
    }

    .activity-time {
      font-size: 12px;
      color: #888;
      margin-bottom: 4px;
    }

    .activity-text {
      font-size: 14px;
      color: #333;
    }

    .activity-text a {
      color: #007bff;
      text-decoration: none;
    }
    
    /*Three boxes of Purchase*/
    
    .box-row {
      display: flex;
      gap: 20px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .info-box {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 20px;
      display: flex;
      align-items: center;
      gap: 15px;
      min-width: 250px;
      flex: 1;
    }

    .icon-circle {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #000000;
    font-size: 23px;
    }

    .info-content {
      flex-grow: 1;
    }

    .info-content h4 {
      margin: 0;
      font-size: 16px;
      color: #333;
      font-weight: 700;
    }

    .info-content p {
      margin: 4px 0 0;
      font-size: 18px;
      font-weight: bold;
      color: #7d7d7d;
    }
    
    h2{
        color: #0f172a;
        font-weight: 400;
        font-size: 22px;
    }
        
    .traffic-h {
        margin-bottom: 20px;
    }
    
    .traffic-h h2{
        margin: 0;
        padding: 0;
        color: #0f172a;
        font-size: 22px;
    }
    
    .traffic-h{
      background: #f8f8f8;
      padding: 8px 10px;
      border-radius: 7px;
    }
    
    /* sales report*/
    
    /*.card-header{*/
    /*  display:flex;*/
    /*  align-items:center;*/
    /*  justify-content:space-between;*/
    /*  padding:18px 20px;*/
    /*  gap:12px;*/
    /*  border-bottom:1px solid var(--border);*/
    /*}*/
    
    .sales-title{
      display:flex;
      gap:12px;
      align-items:center;
    }
    .sales-title h2{
      margin:0;
      font-size:22px;
      color:#0f172a;
    }
    .subtitle{
      margin:2px 0 0;
      font-size:12px;
      color:var(--muted);
    }
    
    .controls{
      display:flex;
      gap:8px;
      align-items:center;
    }
    
    select#rangeSelect{
      appearance:none;
      -webkit-appearance:none;
      -moz-appearance:none;
      border:1px solid transparent;
      padding:8px 12px;
      border-radius:8px;
      background:linear-gradient(180deg, rgba(59,130,246,0.06), rgba(255,255,255,0.02));
      color:var(--muted);
      font-size:13px;
      cursor:pointer;
      min-width:170px;
      box-shadow:0 1px 0 rgba(12,18,28,0.02) inset;
    }
    select#rangeSelect:focus{
      outline:2px solid rgba(59,130,246,0.18);
      border-color:rgba(59,130,246,0.12);
    }
    
    .card-body-fees{
      padding:18px 18px 24px;
    }
    
    .chart-wrap{
      width:100%;
      min-height: 300px;
      height: 300px;
      padding:8px 12px;
    }
    
    .chart-wrap canvas{
      width:100% !important;
      height:100% !important;
    }
    
    @media (max-width:720px){
      .card{ margin:0 12px; }
      .chart-wrap{ height:340px; }
      .controls{ flex-wrap:wrap; gap:6px; }
    }
    
    .visually-hidden{
      position:absolute !important;
      height:1px; width:1px;
      overflow:hidden;
      clip:rect(1px, 1px, 1px, 1px);
      white-space:nowrap;
      border:0; padding:0; margin:-1px;
    }
    
    /*Gender Graph*/
    .gender-h{
        background: #f8f8f8;
        padding: 8px 10px;
        border-radius: 7px;
    }
    
    /*Student Fees Due*/
    
   .student-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #eee;
  padding: 10px 0;
}

.student-row .left {
    display: flex;
    gap: 10px;
}

.left-info {
  display: flex;
  align-items: center;
  gap: 10px;
}

.right-parent {
  font-size: 14px;
  color: #555;
  white-space: nowrap;
}

.av {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  overflow: hidden;
  background: #ccc;
  flex-shrink: 0;
}

.av img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.silhouette {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #8abe44;
  color: white;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: center;
}

.name {
  font-weight: 600;
  margin: 0;
}

.meta {
  font-size: 13px;
  color: #777;
}
    
    canvas#studentRegistrationChart {
    height: 350px !important;
}
</style>

    <div class="content-wrapper">
        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview">
            <div class="statistics-details">
                <div class="top-box">
                    <p class="statistics-title">No. of Schools</p>
                    <div class="box-count">
                        <i class="fa-solid fa-school"></i>
                        <h3 class="rate-percentage">{{ $school ?? 0}}</h3> 
                    </div>
                </div>
                <div class="top-box">
                    <p class="statistics-title">No. of Students</p>
                    <div class="box-count">
                        <i class="fa-solid fa-user-graduate"></i>
                        <h3 class="rate-percentage">{{ $child ?? 0}}</h3> 
                    </div>
                </div>
                <div class="top-box">
                    <p class="statistics-title">Active Fundraiser</p>
                    <div class="box-count">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                        <h3 class="rate-percentage">{{ $acitve_fundraiser ?? 0}}</h3> 
                    </div>
                </div>
                <div class="top-box d-none d-md-block">
                    <p class="statistics-title">Donation</p>
                    <div class="box-count">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                        <h3 class="rate-percentage">{{ $donations ?? 0}}</h3> 
                    </div>
                </div> 
            </div>
            <div class="dues-box">
                <div class="box-row">
                    <div class="info-box">
                      <div class="icon-circle"><i class="fa-solid fa-people-group"></i></div>
                      <div class="info-content">
                        <h4>No of Parent</h4>
                        <p>{{ $parents ?? 0 }}</p>
                      </div>
                    </div>
                  
                    <div class="info-box">
                      <div class="icon-circle">🧾</div>
                      <div class="info-content">
                        <h4>School Form Submission</h4>
                         <p>{{ $school_form ?? 0 }}</p>
                      </div>
                    </div>
                  
                    <div class="info-box">
                      <div class="icon-circle"><i class="fa fa-calendar-check"></i></div>
                      <div class="info-content">
                        <h4>Event Enquires</h4>
                         <p>{{ $event_enquiry ?? 0 }}</p>
                      </div>
                    </div>
                    
                    <div class="info-box">
                      <div class="icon-circle be"><i class="fa fa-calendar-plus"></i></div>
                      <div class="info-content">
                        <h4>General Enquires</h4>
                         <p>{{ $general_enquiry ?? 0 }}</p>
                      </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="admin-charts ac1">
            <div class="card">
                <div class="traffic-h">
                    <h2>Student Registration</h2>
                </div>
                <canvas id="studentRegistrationChart"></canvas>
            </div>
        </div>
        <div class="admin-charts ac2">
            <div class="card">
                <div class="table-container">
                <div class="tb-h">
                  <h2>School Leaderboard</h2>
                </div>
              
                <table id="dashTable" class="aor-table" data-sort="asc">
                    <thead>
                      <tr>
                        <th onclick="sortTable(0)">Position <span class="sort-arrow"></span></th>
                        <th onclick="sortTable(1)">School <span class="sort-arrow"></span></th>
                        <th onclick="sortTable(2)">Amount <span class="sort-arrow"></span></th>
                        <th onclick="sortTable(3)">No of Transaction <span class="sort-arrow"></span></th>
                      </tr>
                    </thead>
                    <tbody>
                      @if($school_donation)
                        @foreach($school_donation as $index => $donation)
                          <tr>
                            <td data-label="Parent">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td data-label="Student">{{ $donation->campaign_name }}</td>
                            <td data-label="Grade">${{ number_format($donation->funds_raised, 2) }}</td>
                            <td data-label="Attendance">{{ $donation->count }}</td>
                          </tr>
                        @endforeach 
                      @endif
                    </tbody>
                </table>
                <a class="tb-btn" href="{{ url('admin/school/enquiry') }}" target="_blank">
                    <button>View All</button>
                </a>
              </div>
  
            </div>
            <div class="card">
                 <!-- Recent Activities -->
                <div class="activity-section">
                    <div class="activity-header">
                      <h3>Recent Activity</h3>
                      <select class="filter-select" id="activityFilter">
                        <option value="all">All Time</option>
                        <option value="yesterday">Yesterday</option>
                        <option value="week">This Week</option>
                        <option value="month">This Month</option>
                        <option value="custom">Last 7 Days</option>
                      </select>
                    </div>
                  
                    <ul class="activity-list" id="activityList">
                      <li class="activity-item">
                        <div class="dot"></div>
                        <div class="activity-content">
                          <div class="activity-text">Mason <strong>registered as child</strong></div>
                          <div class="activity-time">32 min</div>
                        </div>
                      </li>
                      <li class="activity-item">
                        <div class="dot"></div>
                        <div class="activity-content">
                          <div class="activity-text">$60 received donation to <strong>Sponsor page</strong></div>
                          <div class="activity-time">56 min</div>
                        </div>
                      </li>
                      <li class="activity-item">
                        <div class="dot"></div>
                        <div class="activity-content">
                          <div class="activity-text">$50 received donation to <strong>Robert - Class IV</strong></div>
                          <div class="activity-time">2 hrs</div>
                        </div>
                      </li>
                      <li class="activity-item">
                        <div class="dot"></div>
                        <div class="activity-content">
                          <div class="activity-text">Received enquiry for fundraising <a href="#">click here to see</a></div>
                          <div class="activity-time">1 day</div>
                        </div>
                      </li>
                      <li class="activity-item">
                        <div class="dot"></div>
                        <div class="activity-content">
                          <div class="activity-text">$20 received donation to <strong>Darwin - Class II</strong></div>
                          <div class="activity-time">4 days</div>
                        </div>
                      </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="admin-charts ac3">
             <div class="card ac">
                <div class="traffic-h">
                    <h2>School Registration Statistics</h2>
                </div>
                 <div style="width: 100%; height: 350px; margin: 40px auto;">
                   <canvas id="registrationChart"></canvas>
                 </div>
            </div>
        </div>
        <div class="admin-charts ac4">
            <div class="card">
                    <div class="gender-h">
                        <h2>Register Student vs Active Fundraiser</h2>
                    </div>
                    <div style="width: 100%; height: 540px;">
                      <canvas id="genderChart"></canvas>
                    </div>
                </div>
            <div class="card">
             <header class="card-header">
               <div class="fees-title">
                 <h2 id="cardTitle">Recent Student Registrations</h2>
               </div>
             </header>
           
             <div class="card-body-fees">
               <ul id="studentsList" class="students-list" role="list" aria-label="Recently registered students">
                 <!-- rows injected by JS -->
               </ul>
               <a href="{{ url('admin/students/list') }}" target="_blank" class="tb-btn"><button>View All</button></a>
             </div>
           </div>
        </div>
    </div>
   
    
    <!-- Chart.js CDN -->

<!--Charts JS-->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const ctx = document.getElementById("registrationChart");

  if (!ctx) {
    console.error("Chart canvas not found!");
    return;
  }

  new Chart(ctx, {
    type: "line",
    data: {
      labels: [
        '<?php echo $school_date_wise != null ? $school_date_wise : ''?>'
      ],
      datasets: [{
        label: "School Registrations",
        data: [<?php echo $school_date_wise_count != null ? $school_date_wise_count : ''?>],
        borderColor: "#05abd7",
        backgroundColor: "rgba(5,171,215,0.15)",
        fill: true,
        tension: 0.4,
        borderWidth: 2,
        pointRadius: 4,
        pointBackgroundColor: "#05abd7",
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: "top",
          labels: {
            usePointStyle: true,
            font: {
              size: 13,
              family: "'Segoe UI', sans-serif"
            }
          }
        },
        tooltip: {
          backgroundColor: "#fff",
          titleColor: "#333",
          bodyColor: "#333",
          borderColor: "#05abd7",
          borderWidth: 1,
          callbacks: {
            label: function(context) {
              return ` ${context.parsed.y} Registrations`;
            }
          }
        }
      },
      scales: {
        x: {
          title: {
            display: true,
            text: "Date",
            font: { size: 13 },
            color: "#555"
          },
          grid: { display: false }
        },
        y: {
          beginAtZero: true,
          title: {
            display: true,
            text: "Number of Registrations",
            font: { size: 13 },
            color: "#555"
          },
          grid: {
            color: "#eee"
          }
        }
      }
    }
  });
});
</script>

<!--School Registration-->
<script>
const ctx = document.getElementById("studentRegistrationChart").getContext("2d");

new Chart(ctx, {
  type: "line",
  data: {
    labels: [
      '<?php echo $date_wise != null ? $date_wise : " "?>'
    ],
    datasets: [{
      label: "Student Registrations",
      data: [<?php echo $date_wise_count != null ? $date_wise_count : " "?>],
      borderColor: "#05abd7",
      backgroundColor: "#05abd7",
      tension: 0.4,
      fill: false,
      pointBackgroundColor: "blue",
      pointBorderColor: "blue",
      pointRadius: 4,
      pointHoverRadius: 6,
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    interaction: {
      mode: "nearest",
      intersect: false
    },
    animation: {
      duration: 1200,
      easing: "easeOutQuart"
    },
    plugins: {
      legend: {
        display: true,
        position: "top",
        labels: {
          font: {
            size: 13,
            family: "'Segoe UI', sans-serif"
          },
          color: "#333"
        }
      },
      title: {
        display: true,
        text: "Monthly Student Registrations",
        color: "#222",
        font: {
          size: 16,
          weight: "bold"
        }
      },
      tooltip: {
        backgroundColor: "rgba(0,0,0,0.7)",
        titleFont: { size: 13 },
        bodyFont: { size: 12 },
        callbacks: {
          label: function(context) {
            return ` ${context.parsed.y} students`;
          }
        }
      }
    },
    scales: {
      x: {
        grid: { display: false },
        ticks: { color: "#555" }
      },
      y: {
        beginAtZero: true,
        ticks: {
          color: "#555",
          callback: function(value) {
            return value + " students";
          }
        },
        grid: { color: "#eee" }
      }
    },
    elements: {
      line: {
        borderWidth: 2
      }
    }
  }
});
</script>

<!--Gender Active Fundraiser-->
<script>
document.addEventListener("DOMContentLoaded", function() {
  const ctx = document.getElementById("genderChart").getContext("2d");

  new Chart(ctx, {
    type: "bar",
    data: {
      labels: ["Registered", "Active"], // separate bars
      datasets: [
        {
          label: "Students",
          data: [<?php echo $child ? $child : 0 ?>, <?php echo $acitve_fundraiser ? $acitve_fundraiser : 0 ?>],
          backgroundColor: ["rgba(5,171,215,0.9)", "rgba(243,32,133,0.9)"],
          borderRadius: 10,
          barThickness: 60
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: {
        duration: 1200,
        easing: "easeOutQuart"
      },
      plugins: {
        legend: {
          display: false // no need for legend now
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              const label = context.label;
              const value = context.parsed.y;
              return `${label}: ${value}`;
            },
            afterBody: function(context) {
              const total = context[0].chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
              return `Total: ${total}`;
            }
          }
        }
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: {
            font: { size: 14, family: "'Segoe UI', sans-serif" },
            color: "#333"
          }
        },
        y: {
          beginAtZero: true,
          grid: { color: "#eee" },
          ticks: { stepSize: 100 }
        }
      }
    }
  });
});
</script>

<!--// Table-->
<script>
// 🔍 Filter function (matches starting letters only)
document.getElementById("searchInput").addEventListener("keyup", function () {
  const filter = this.value.toLowerCase();
  const rows = document.querySelectorAll("#dashTable tbody tr");

  rows.forEach(row => {
    const firstColText = row.cells[0].textContent.toLowerCase(); // Parent name
    row.style.display = firstColText.startsWith(filter) ? "" : "none";
  });
});

// 🔃 Sort function with arrow update
function sortTable(colIndex) {
  const table = document.getElementById("dashTable");
  const rows = Array.from(table.tBodies[0].rows);
  const ths = table.querySelectorAll("th");
  const current = ths[colIndex];
  const isAsc = !current.classList.contains("sorted-asc");

  // remove old arrows
  ths.forEach(th => th.classList.remove("sorted-asc", "sorted-desc"));

  // sort
  rows.sort((a, b) => {
    const aText = a.cells[colIndex].textContent.trim().toLowerCase();
    const bText = b.cells[colIndex].textContent.trim().toLowerCase();
    return isAsc ? aText.localeCompare(bText) : bText.localeCompare(aText);
  });

  rows.forEach(row => table.tBodies[0].appendChild(row));
  current.classList.add(isAsc ? "sorted-asc" : "sorted-desc");
}
</script>

<!--Students img data table-->
<script>
    const sampleStudents = <?php echo $child_registration; ?>;

const studentsListEl = document.getElementById('studentsList');

// ---- Helper to create elements
function el(tag, props = {}, children = []) {
  const node = document.createElement(tag);
  Object.entries(props).forEach(([k, v]) => {
    if (k === 'class') node.className = v;
    else if (k.startsWith('data-')) node.setAttribute(k, v);
    else if (k === 'html') node.innerHTML = v;
    else node[k] = v;
  });
  (Array.isArray(children) ? children : [children]).forEach(c => {
    if (!c && c !== 0) return;
    node.appendChild(typeof c === 'string' ? document.createTextNode(c) : c);
  });
  return node;
}

// ---- Avatar creation
function createAvatar(avatarUrl, name){
  const wrap = el('div', { class: 'av' });
  if (avatarUrl){
    const img = el('img', { src: avatarUrl, alt: `${name} avatar` });
    img.onerror = () => {
      wrap.innerHTML = '';
      wrap.appendChild(createSilhouette(name));
    };
    wrap.appendChild(img);
  } else {
    wrap.appendChild(createSilhouette(name));
  }
  return wrap;
}

function createSilhouette(name){
  const initials = name.split(' ').slice(0,2).map(n => n[0]).join('').toUpperCase();
  return el('div', { class: 'silhouette', title: name }, [initials]);
}

// ---- Render student row
function renderStudentRow(student){
  const row = el('li', { class: 'student-row', role: 'listitem', 'data-id': student.id });

  // avatar + info (left)
  const left = el('div', { class: 'left' });
  left.appendChild(createAvatar(student.avatar, student.name));

  const info = el('div', { class: 'info' });
  info.appendChild(el('p', { class: 'name' }, [student.name]));
  info.appendChild(el('p', { class: 'school' }, [student.school]));
  left.appendChild(info);

  // parent (right)
  const right = el('div', { class: 'right' }, [el('p', { class: 'parent' }, [student.parent])]);

  row.appendChild(left);
  row.appendChild(right);
  return row;
}

// ---- Render list
function renderStudentsList(students){
  studentsListEl.innerHTML = '';
  students.forEach(s => {
    const row = renderStudentRow(s);
    studentsListEl.appendChild(row);
  });
}

renderStudentsList(sampleStudents);

</script>

@endsection