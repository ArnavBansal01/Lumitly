/**
 * Lumitly Statistics Dashboard - Dynamic Logic (scripts/main.js)
 * This file handles backend data fetching, profile updates, and user interactions.
 */

// Placeholder for the backend API URL
const API_BASE_URL = '/api/stats/'; 

// Function to simulate fetching user data (replace with actual fetch call)
async function fetchUserData(userId) {
  console.log(`Fetching data for user: ${userId}...`);
  try {
    // --- ACTUAL BACKEND FETCH LOGIC GOES HERE ---
    // const response = await fetch(`${API_BASE_URL}user/${userId}`);
    // const data = await response.json();
    
    // --- SIMULATED DATA FOR NOW ---
    const data = {
      xpPoints: 1567,
      xpGoal: 2100,
      modulesCompleted: 75,
      activeTimeHours: 91.55,
      quizAccuracy: 76.9,
      streakDays: 18,
      totalStreakDots: 28,
      weakSpots: ["Async/Await functions", "Js HTML DOM"]
    };
    
    return data;
  } catch (error) {
    console.error("Error fetching user statistics:", error);
    return null;
  }
}

// Function to update the HTML with fetched data
function updateDashboard(stats) {
  if (!stats) return;

  // 1. XP Points
  const xpPercent = (stats.xpPoints / stats.xpGoal) * 100;
  document.querySelector('.text-2xl.font-bold').textContent =
    `${stats.xpPoints.toLocaleString()} / ${stats.xpGoal.toLocaleString()}`;
  document.querySelector('.w-full.bg-gray-700 > div').style.width = `${xpPercent}%`;

  // 2. Modules Completed
  document.querySelector('.text-6xl.font-extrabold.text-blue-400').textContent =
    stats.modulesCompleted;

  // 3. Total Active Time
  document.querySelector('.text-6xl.font-extrabold.text-purple-400').innerHTML =
    `${stats.activeTimeHours.toFixed(2)} <span class="text-4xl font-normal text-gray-400">hours</span>`;

  // 4. Quiz Accuracy (Text + Chart)
  document.querySelector('.text-6xl.font-extrabold.text-green-400').textContent =
    `${stats.quizAccuracy}%`;
  document.querySelector('circle[stroke-dasharray]').setAttribute(
    'stroke-dasharray',
    `${stats.quizAccuracy}, 100`
  );

  // 5. Weak Spots
  const weakSpotsList = document.querySelector('.neon-border:last-child ul');
  weakSpotsList.innerHTML = stats.weakSpots
    .map(
      spot => `
      <li class="flex items-center">
        <i data-lucide="chevron-right" class="w-4 h-4 mr-2 text-red-500"></i>
        ${spot}
      </li>
    `
    )
    .join('');

  // 6. (Optional) Streak Dots Logic Placeholder
  const streakContainer = document.querySelector('.flex.flex-wrap.gap-2');
  if (streakContainer) {
    // You could dynamically render streak dots here later
  }

  console.log("Dashboard updated with new data.");
}

// --- Profile Section Logic ---
function previewImage(event) {
  const reader = new FileReader();
  reader.onload = function () {
    document.getElementById('profile-image').src = reader.result;
  };
  reader.readAsDataURL(event.target.files[0]);
}

function saveProfile() {
  const name = document.getElementById('name').value;
  const email = document.getElementById('email').value;
  const phone = document.getElementById('phone').value;
  alert(`✅ Profile Updated!\n\nName: ${name}\nEmail: ${email}\nPhone: ${phone}`);
}

// --- Initialization ---
async function initDashboard() {
  const currentUserId = 'aarav-1234';
  const statsData = await fetchUserData(currentUserId);
  updateDashboard(statsData);
}

// Run scripts when the page is fully loaded
document.addEventListener('DOMContentLoaded', initDashboard);

const fadeEnd = parseInt(
  getComputedStyle(document.documentElement).getPropertyValue('--fade-distance')
);

window.addEventListener("load", () => {
  setTimeout(() => lucide.createIcons(), 100);
});
// --- Profile Photo Upload Preview ---
document.addEventListener("DOMContentLoaded", () => {
  const imageUpload = document.getElementById("image-upload");
  const profileImage = document.getElementById("profile-image");

  if (imageUpload && profileImage) {
    imageUpload.addEventListener("change", function (event) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          profileImage.src = e.target.result;

          // Optional: Save the uploaded image to localStorage
          localStorage.setItem("profileImage", e.target.result);
        };
        reader.readAsDataURL(file);
      }
    });

    // Load saved image from localStorage if exists
    const savedImage = localStorage.getItem("profileImage");
    if (savedImage) {
      profileImage.src = savedImage;
    }
  }
});
