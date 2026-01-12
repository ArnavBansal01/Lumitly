<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumitly</title>
    <!-- Link to Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Link to CSS -->
    <link rel="stylesheet" href="styles/index.css">
    
    <link rel="stylesheet" href="styles/index2.css">
    
    <link rel="stylesheet" href="styles/global/style-footer.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!--
    <link rel="stylesheet" href="style_nav_n_footer.css">

    -->
    <link rel="shortcut icon" href="https://i.ibb.co/d4YVvQ8w/logo.png" type="image/x-icon">
</head>
<body>
  

<nav>
  <div class="logo">
    <img src="https://i.ibb.co/d4YVvQ8w/logo.png" alt="" srcset="">
    <br>
    <div class="name">Lumitly</div>
  </div>

  <div>
  </div>
</nav>
<form action="index.php" method="post" class="question-form">
  <p class="question">What excites you the most to learn?</p>

    <label class="option" for="opt1">
        <a href="../dashboard/index.html">
            <input type="radio" name="engineering" id="opt1" value="building">
            <span>Building & Creating (Engineering, Coding, Design)</span>
        </a>
    </label>

    <label class="option" for="opt2">
    
        <a href="../dashboard/index.html">
            <input type="radio" name="science" id="opt2" value="exploring">
            <span>Exploring & Discovering (Science, Research, Space, History)</span>
        </a>
    </label>

      <label class="option" for="opt3">
        <a href="../dashboard/index.html">
            <input type="radio" name="creative_arts" id="opt3" value="expressing">
            <span>Expressing & Designing (Arts, Writing, Communication, Creativity)</span>
        </a>
    </label>

  <label class="option" for="opt4">
        <a href="../dashboard/index.html">  
            <input type="radio" name="problem_solving" id="opt4" value="solving">
            <span>Solving & Analyzing (Maths, Logic, Finance, Problem-Solving)</span>
        </a>
    </label>
</form>



    
<div id="glow1" class="glow"></div>
  <div id="glow2" class="glow"></div>
  <div id="glow3" class="glow"></div>
  <div id="glow4" class="glow"></div>
  <div id="glow5" class="glow"></div>
  <div id="glow6" class="glow"></div>
  <div id="glow7" class="glow"></div>
  <div id="glow8" class="glow"></div>


  



    <!-- JavaScript for Mobile Menu -->
    <script>
        function toggleMenu() {
            const menu = document.getElementById("mobile-menu");
            const button = document.querySelector(".hamburger-menu");
            menu.style.display = (menu.style.display === "block") ? "none" : "block";

            // Tap effect on button
            button.classList.add("tapped");
            setTimeout(() => button.classList.remove("tapped"), 150);
        }

        document.addEventListener("DOMContentLoaded", function () {
    let heroBg = document.querySelector(".hero::before");  
    let iteration = 0;

    function applyBlurCycle() {
        let blurAmount = 90;  // Max blur level
        let clearAmount = 1;  // Min blur level
        let transitionTime;

        if (iteration < 3) {
            transitionTime = 1000; // 1s for first 3 iterations
        } else if (iteration < 5) {
            transitionTime = 1500; // 1.5s for next 2 iterations
        } else {
            transitionTime = 2000; // 2s for last 2 iterations
        }

        // Apply blur
        heroBg.style.filter = `blur(${blurAmount}px)`;
        heroBg.style.transition = `filter ${transitionTime / 1000}s ease-in-out`;

        // Remove blur after transitionTime
        setTimeout(() => {
            heroBg.style.filter = `blur(${clearAmount}px)`;
            heroBg.style.transition = `filter ${transitionTime / 1000}s ease-in-out`;
        }, transitionTime);

        iteration = (iteration + 1) % 7; // Reset after 7 iterations
        setTimeout(applyBlurCycle, transitionTime * 2); // Loop with calculated time
    }

    applyBlurCycle();
});
var obj = document.getElementById("hero-headline");



    button = document.getElementById("next-button");
    var x = 1;


    </script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    var years = [2014, 2016, 2018, 2020, 2022, 2024, 2025]; 
    var androidUsers = [1, 1.8, 2.5, 3.2, 3.8, 4.2, 4.5]; // Growth in billions 

    var trace1 = {
        x: years,
        y: androidUsers,
        type: 'scatter',
        mode: 'lines+markers',
        name: 'Android Users (Billions)',
        line: {
            color: '#6ccae8',
            width: 2 // Thin line
        },
        marker: {
            color: '#6ccae8',
            size: 14, // Thicker marker
            symbol: 'circle' // Built-in triangle
        }
    };

    var layout = {
        title: "Android Growth (2014–2025)",
        xaxis: {
            title: { text: "Year", font: { color: "#cb5bff" } },
            tickfont: { color: "#cb5bff" },
            showgrid: false // remove vertical grid lines
        },
        yaxis: {
            title: { text: "Users (Billions)", font: { color: "#ff03d7" } },
            tickfont: { color: "#cb5bff" },
            gridcolor: "#333" // optional: keep horizontal grid
        },
        plot_bgcolor: "rgba(0,0,0,0)",
        paper_bgcolor: "rgba(0,0,0,0)",
        font: { color: "#ffffff" }
    };

    Plotly.newPlot('trust-chart', [trace1], layout);
});


document.querySelectorAll('.option input[type="radio"]').forEach(radio => {
  radio.addEventListener('change', () => {
    console.log(`Selected option: ${radio.value}`);
  });
});

</script>
</body>

</html>

