/**
 * Lumitly Statistics Dashboard - Dynamic Logic (scripts/main.js)
 * * This file is for fetching data from the backend and updating the HTML content.
 * All functions related to user interaction and data updates should live here.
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
        
        // Return the parsed data
        return data;

    } catch (error) {
        console.error("Error fetching user statistics:", error);
        // Fallback or error handling
        return null;
    }
}

// Function to update the HTML with the fetched data
function updateDashboard(stats) {
    if (!stats) return;

    // 1. Update XP Points
    const xpPercent = (stats.xpPoints / stats.xpGoal) * 100;
    document.querySelector('.text-2xl.font-bold').textContent = `${stats.xpPoints.toLocaleString()} / ${stats.xpGoal.toLocaleString()}`;
    document.querySelector('.w-full.bg-gray-700 > div').style.width = `${xpPercent}%`;

    // 2. Update Modules Completed
    document.querySelector('.text-6xl.font-extrabold.text-blue-400').textContent = stats.modulesCompleted;

    // 3. Update Total Active Time
    document.querySelector('.text-6xl.font-extrabold.text-purple-400').innerHTML = 
        `${stats.activeTimeHours.toFixed(2)} <span class="text-4xl font-normal text-gray-400">hours</span>`;

    // 4. Update Quiz Accuracy (Text and Chart)
    document.querySelector('.text-6xl.font-extrabold.text-green-400').textContent = `${stats.quizAccuracy}%`;
    document.querySelector('circle[stroke-dasharray]').setAttribute('stroke-dasharray', `${stats.quizAccuracy}, 100`);

    // 5. Update Weak Spots
    const weakSpotsList = document.querySelector('.neon-border:last-child ul');
    weakSpotsList.innerHTML = stats.weakSpots.map(spot => `
        <li class="flex items-center">
            <i data-lucide="chevron-right" class="w-4 h-4 mr-2 text-red-500"></i>
            ${spot}
        </li>
    `).join('');
    
    // 6. Update Streak Dots (Optional: More complex logic needed, but shows the concept)
    const streakContainer = document.querySelector('.flex.flex-wrap.gap-2');
    if (streakContainer) {
        // Simple update: We would typically re-render the dots based on the stats.streakDays array
    }

    console.log("Dashboard updated with new data.");
}

// Initialization function called when the DOM is ready
async function initDashboard() {
    // In a real app, userId would come from authentication state
    const currentUserId = 'aarav-1234'; 
    
    const statsData = await fetchUserData(currentUserId);
    updateDashboard(statsData);
}

// Wait for the document to fully load before running the main script
document.addEventListener('DOMContentLoaded', initDashboard);


const fadeEnd = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--fade-distance'));
window.addEventListener("load", () => {
  setTimeout(() => lucide.createIcons(), 100);
});
