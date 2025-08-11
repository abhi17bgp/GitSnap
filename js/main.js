// Global variables
let currentUser = null;
let recentSearches = [];

// DOM Content Loaded
document.addEventListener("DOMContentLoaded", function () {
  initializeApp();
});

// Initialize the application
function initializeApp() {
  // Check if user is logged in from localStorage or sessionStorage
  let userJSON = localStorage.getItem("currentUser");
  if (!userJSON) {
    userJSON = sessionStorage.getItem("currentUser");
  }
  
  if (userJSON) {
    try {
      currentUser = JSON.parse(userJSON);
      // Initialize window.recentSearches
      window.recentSearches = [];
    } catch (error) {
      // If there's an error parsing the JSON, clear storage
      localStorage.removeItem("currentUser");
      sessionStorage.removeItem("currentUser");
      currentUser = null;
    }
  } else {
    currentUser = null;
    window.recentSearches = [];
  }

  // Event listeners for modals
  // Store the login modal handler function so we can remove it later
  window.loginModalHandler = () => showModal("loginModal");
  document
    .getElementById("loginBtn")
    .addEventListener("click", window.loginModalHandler);
  document
    .getElementById("signupBtn")
    .addEventListener("click", () => showModal("signupModal"));

  // Form submissions
  document.getElementById("loginForm").addEventListener("submit", handleLogin);
  document
    .getElementById("signupForm")
    .addEventListener("submit", handleSignup);
  document
    .getElementById("resetPasswordForm")
    .addEventListener("submit", handleResetPassword);
    
  // Check for password reset token in URL
  checkForResetToken();

  // Search functionality
  document
    .getElementById("username")
    .addEventListener("keypress", function (e) {
      if (e.key === "Enter") {
        searchProfile();
      }
    });

  // Check login status and update UI
  updateAuthUI();

  // Update search visibility based on login status
  updateSearchVisibility();
}

// Update search visibility based on login status
function updateSearchVisibility() {
  const searchSection = document.getElementById("search");
  const recentSearchesSection = document.getElementById("recentSearches");
  const loginFooter = document.getElementById("loginFooter");
  const heroSection = document.querySelector(
    ".relative.bg-gradient-to-r.from-blue-600.to-purple-600"
  );

  if (currentUser) {
    // User is logged in - show search and recent searches, hide login footer and hero section
    searchSection.classList.remove("hidden");
    recentSearchesSection.classList.remove("hidden");
    loginFooter.classList.add("hidden");

    // Hide the hero section (landing page) when user is logged in
    if (heroSection) {
      heroSection.classList.add("hidden");
    }

    // Load user-specific search history
    loadUserSearchHistory();
  } else {
    // User is not logged in - hide search and recent searches, show login footer and hero section
    searchSection.classList.add("hidden");
    recentSearchesSection.classList.add("hidden");
    loginFooter.classList.remove("hidden");

    // Show the hero section (landing page) when user is not logged in
    if (heroSection) {
      heroSection.classList.remove("hidden");
    }

    // Clear recent searches when no user is logged in
    window.recentSearches = [];
    displayRecentSearches();
  }
}

// Modal functions
function showModal(modalId) {
  const modal = document.getElementById(modalId);
  // First add the modal-backdrop class for blur effect
  modal.classList.add("modal-backdrop");
  // Remove hidden class to show the modal with animation
  modal.classList.remove("hidden");
  // Prevent body scrolling when modal is open
  document.body.style.overflow = "hidden";
  
  // Focus the first input field in the modal
  setTimeout(() => {
    const firstInput = modal.querySelector('input');
    if (firstInput) firstInput.focus();
  }, 100);
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  modal.classList.add("hidden");
  modal.classList.remove("modal-backdrop");
  // Restore body scrolling
  document.body.style.overflow = "";
}

// Function to switch between modals
function openModal(modalId) {
  // Add a small delay to make the transition smoother
  setTimeout(() => {
    showModal(modalId);
  }, 50);
}

// Authentication functions
async function handleLogin(e) {
  e.preventDefault();
  const formData = new FormData(e.target);
  const email =
    formData.get("email") ||
    e.target.querySelector('input[type="email"]').value;
  const password =
    formData.get("password") ||
    e.target.querySelector('input[type="password"]').value;
  const rememberMe = e.target.querySelector('#remember-me').checked;

  try {
    const response = await fetch("api/auth.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        action: "login",
        email: email,
        password: password,
      }),
    });

    const data = await response.json();

    if (data.success) {
      currentUser = data.user;
      // Save user data to localStorage if remember me is checked
      if (rememberMe) {
        localStorage.setItem("currentUser", JSON.stringify(data.user));
      } else {
        // If remember me is not checked, use sessionStorage instead
        // This will be cleared when the browser is closed
        sessionStorage.setItem("currentUser", JSON.stringify(data.user));
        // Make sure to clear localStorage to avoid conflicts
        localStorage.removeItem("currentUser");
      }
      closeModal("loginModal");
      updateAuthUI();
      updateSearchVisibility();
      loadUserSearchHistory();
      showNotification("Login successful!", "success");
    } else {
      showNotification(data.message || "Login failed", "error");
    }
  } catch (error) {
    showNotification("An error occurred during login", "error");
  }
}

// Password reset functions
// Function removed as we're using direct password reset without the forgot password flow

async function handleResetPassword(e) {
  e.preventDefault();
  const formData = new FormData(e.target);
  const email = formData.get("email") || e.target.querySelector('#resetEmail').value;
  const password = formData.get("password") || e.target.querySelector('#newPassword').value;
  const confirmPassword = formData.get("confirmPassword") || e.target.querySelector('#confirmPassword').value;

  if (!email) {
    showNotification("Please enter your email address", "error");
    return;
  }

  if (password !== confirmPassword) {
    showNotification("Passwords do not match", "error");
    return;
  }

  if (password.length < 6) {
    showNotification("Password must be at least 6 characters", "error");
    return;
  }

  try {
    const response = await fetch("api/auth.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        action: "reset_password",
        email: email,
        password: password
      }),
    });

    const data = await response.json();

    if (data.success) {
      showNotification("Password reset successful! You can now log in with your new password.", "success");
      closeModal("resetPasswordModal");
      showModal("loginModal");
    } else {
      showNotification(data.message || "Failed to reset password", "error");
    }
  } catch (error) {
    showNotification("An error occurred while resetting your password", "error");
  }
}

function checkForResetToken() {
  // This function is kept for compatibility but functionality is changed
  // since we're now using direct password reset without tokens
  const urlParams = new URLSearchParams(window.location.search);
  const email = urlParams.get('reset_email');
  
  if (email) {
    // Set the email in the reset password form
    const emailInput = document.querySelector('#resetEmail');
    if (emailInput) {
      emailInput.value = email;
      // Show the reset password modal
      showModal("resetPasswordModal");
      // Clean the URL to remove the email parameter
      window.history.replaceState({}, document.title, window.location.pathname);
    }
  }
}

async function handleSignup(e) {
  e.preventDefault();
  const formData = new FormData(e.target);
  const name =
    formData.get("name") || e.target.querySelector('input[type="text"]').value;
  const email =
    formData.get("email") ||
    e.target.querySelector('input[type="email"]').value;
  const password =
    formData.get("password") ||
    e.target.querySelector('input[type="password"]').value;

  try {
    const response = await fetch("api/auth.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        action: "signup",
        name: name,
        email: email,
        password: password,
      }),
    });

    const data = await response.json();
    if (data.success) {
      currentUser = data.user;
      // Save user data to localStorage
      localStorage.setItem("currentUser", JSON.stringify(data.user));
      closeModal("signupModal");
      updateAuthUI();
      updateSearchVisibility();
      loadUserSearchHistory();
      showNotification("Account created successfully!", "success");
    } else {
      showNotification(data.message || "Signup failed", "error");
    }
  } catch (error) {
    showNotification("An error occurred during signup", "error");
  }
}

function updateAuthUI() {
  const loginBtn = document.getElementById("loginBtn");
  const signupBtn = document.getElementById("signupBtn");
  const profileBtn = document.getElementById("profileBtn");

  if (currentUser) {
    // Make welcome message completely non-clickable
    loginBtn.textContent = `Welcome, ${currentUser.name}`;
    // Remove all click functionality
    loginBtn.onclick = null;
    // Remove the event listener using the stored handler function
    if (window.loginModalHandler) {
      loginBtn.removeEventListener("click", window.loginModalHandler);
    }
    loginBtn.style.pointerEvents = "none";
    loginBtn.style.cursor = "default";
    loginBtn.removeAttribute("href");
    loginBtn.classList.remove("hover:text-gray-900");
    
    // Show profile button
    profileBtn.classList.remove("hidden");
    profileBtn.onclick = function(e) {
      e.preventDefault();
      showUserProfile();
      return false;
    };
    
    signupBtn.textContent = "Logout";
    signupBtn.onclick = logout;
  } else {
    loginBtn.textContent = "Login";
    loginBtn.href = "#";
    loginBtn.style.cursor = "pointer";
    loginBtn.style.pointerEvents = "auto";
    // Remove any existing click handlers first
    if (window.loginModalHandler) {
      loginBtn.removeEventListener("click", window.loginModalHandler);
    }
    // Add the event listener back
    loginBtn.addEventListener("click", window.loginModalHandler);
    loginBtn.classList.add("hover:text-gray-900");
    
    // Hide profile button when logged out
    profileBtn.classList.add("hidden");
    
    signupBtn.textContent = "Sign Up";
    signupBtn.onclick = function (e) {
      e.preventDefault();
      showModal("signupModal");
    };
  }
}

// User Profile Functions
function showUserProfile() {
  if (!currentUser) {
    showNotification("Please log in to view your profile", "error");
    return;
  }
  
  // Populate user profile information
  document.getElementById("profileName").textContent = currentUser.name;
  document.getElementById("profileEmail").textContent = currentUser.email;
  
  // Show the profile modal
  showModal("userProfileModal");
  
  // Set up delete account button
  document.getElementById("deleteAccountBtn").onclick = function() {
    closeModal("userProfileModal");
    showModal("deleteAccountConfirmModal");
  };
  
  // Set up confirm delete button
  document.getElementById("confirmDeleteAccountBtn").onclick = deleteAccount;
}

async function deleteAccount() {
  if (!currentUser) {
    showNotification("You must be logged in to delete your account", "error");
    return;
  }
  
  try {
    const response = await fetch("api/delete_account.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        user_id: currentUser.id
      }),
    });

    const data = await response.json();
    
    if (data.success) {
      showNotification("Your account has been deleted successfully", "success");
      closeModal("deleteAccountConfirmModal");
      logout();
    } else {
      showNotification(data.message || "Failed to delete account", "error");
    }
  } catch (error) {
    console.error("Error deleting account:", error);
    showNotification("An error occurred while deleting your account", "error");
  }
}

function logout() {
  // Close any open modals first
  closeModal("loginModal");
  closeModal("signupModal");

  // Clear user data
  currentUser = null;
  localStorage.removeItem("currentUser");
  
  // Clear all search-related data
  window.recentSearches = [];
  localStorage.removeItem("recentSearches");
  
  // Clear the search input
  const searchInput = document.getElementById("username");
  if (searchInput) searchInput.value = "";
  
  // Clear any displayed profile data
  const profileContainer = document.getElementById("profile");
  if (profileContainer) profileContainer.innerHTML = "";
  
  // Hide the profile section
  const profileSection = document.getElementById("profileSection");
  if (profileSection) profileSection.classList.add("hidden");

  // Update UI
  updateAuthUI();
  updateSearchVisibility();
  displayRecentSearches();

  // Reset both login and signup forms
  document.getElementById("loginForm").reset();
  document.getElementById("signupForm").reset();
  
  // Close user profile modal if open
  closeModal("userProfileModal");
  closeModal("deleteAccountConfirmModal");
}

// GitHub Profile Search
async function searchProfile() {
  const username = document.getElementById("username").value.trim();

  if (!username) {
    showNotification("Please enter a GitHub username", "error");
    return;
  }
  
  // Check if user is logged in
  if (!currentUser) {
    showNotification("Please log in to search GitHub profiles", "info");
    showModal("loginModal");
    return;
  }

  showLoading(true);

  try {
    // Fetch GitHub profile data
    const response = await fetch(`https://api.github.com/users/${username}`);

    // Check for rate limiting
    if (response.status === 403) {
      const rateLimitRemaining = response.headers.get("X-RateLimit-Remaining");
      const rateLimitReset = response.headers.get("X-RateLimit-Reset");

      if (rateLimitRemaining === "0") {
        const resetDate = new Date(rateLimitReset * 1000);
        const resetTime = resetDate.toLocaleTimeString();
        showNotification(
          `GitHub API rate limit exceeded. Limit resets at ${resetTime}`,
          "error"
        );
        showLoading(false);
        return;
      }
    }

    const profileData = await response.json();

    if (response.ok) {
      // Fetch additional data
      const [reposResponse, followersResponse] = await Promise.all([
        fetch(
          `https://api.github.com/users/${username}/repos?per_page=100&sort=updated`
        ),
        fetch(`https://api.github.com/users/${username}/followers?per_page=5`),
      ]);

      const repos = await reposResponse.json();
      const followers = await followersResponse.json();

      displayProfile(profileData, repos, followers);

      // Only save searches if user is logged in
      if (currentUser) {
        saveToRecentSearches(username, profileData);
      }
    } else {
      // Handle different error cases
      if (response.status === 404) {
        showNotification(
          `User "${username}" not found. Please check the username and try again.`,
          "error"
        );
      } else if (
        profileData.message &&
        profileData.message.includes("API rate limit exceeded")
      ) {
        showNotification(
          "GitHub API rate limit exceeded. Please try again later.",
          "error"
        );
      } else {
        showNotification(
          `Error: ${profileData.message || "Unknown error occurred"}`,
          "error"
        );
      }
    }
  } catch (error) {
    console.error("GitHub API Error:", error);
    if (
      error.name === "TypeError" &&
      error.message.includes("Failed to fetch")
    ) {
      showNotification(
        "Network error. Please check your internet connection.",
        "error"
      );
    } else {
      showNotification(
        `Error fetching profile data: ${error.message || "Unknown error"}`,
        "error"
      );
    }
  } finally {
    showLoading(false);
  }
}

function displayProfile(profile, repos, followers) {
  const profileSection = document.getElementById("profileSection");
  const profileContent = document.getElementById("profileContent");

  // Only display profile if user is logged in
  if (!currentUser) {
    showNotification("Please log in to view full profile details", "info");
    return;
  }

  const profileHTML = `
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Profile Info -->
            <div class="lg:w-1/3">
                <div class="text-center">
                    <img src="${profile.avatar_url}" alt="${profile.login}" 
                         class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900">${
                      profile.name || profile.login
                    }</h2>
                    <p class="text-gray-600">@${profile.login}</p>
                    ${
                      profile.bio
                        ? `<p class="mt-2 text-gray-700">${profile.bio}</p>`
                        : ""
                    }
                    
                    <div class="mt-4 flex justify-center space-x-4">
                        <div class="text-center">
                            <div class="text-xl font-bold text-gray-900">${
                              profile.public_repos
                            }</div>
                            <div class="text-sm text-gray-600">Repositories</div>
                        </div>
                        <div class="text-center">
                            <div class="text-xl font-bold text-gray-900">${
                              profile.followers
                            }</div>
                            <div class="text-sm text-gray-600">Followers</div>
                        </div>
                        <div class="text-center">
                            <div class="text-xl font-bold text-gray-900">${
                              profile.following
                            }</div>
                            <div class="text-sm text-gray-600">Following</div>
                        </div>
                    </div>
                    
                    ${
                      profile.location
                        ? `
                        <div class="mt-4 flex items-center justify-center text-gray-600">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            <span>${profile.location}</span>
                        </div>
                    `
                        : ""
                    }
                    
                    ${
                      profile.blog
                        ? `
                        <div class="mt-2">
                            <a href="${profile.blog}" target="_blank" 
                               class="text-indigo-600 hover:text-indigo-800">
                                <i class="fas fa-link mr-1"></i>Website
                            </a>
                        </div>
                    `
                        : ""
                    }
                    
                    <div class="mt-4">
                        <a href="${profile.html_url}" target="_blank" 
                           class="inline-flex items-center px-4 py-2 bg-githubGreen text-white rounded-md hover:bg-green-600">
                            <i class="fab fa-github mr-2"></i>View on GitHub
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Repositories and Followers -->
            <div class="lg:w-2/3">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- All Repositories -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">All Repositories</h3>
                        <div class="space-y-3 max-h-96 overflow-y-auto pr-2" style="scrollbar-width: thin;">
                            ${
                              repos.length > 0
                                ? repos
                                    .map(
                                      (repo) => `
                                    <div class="bg-white rounded p-3 shadow-sm">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <a href="${
                                                  repo.html_url
                                                }" target="_blank" 
                                                   class="font-medium text-gray-900 hover:text-indigo-600">${
                                                     repo.name
                                                   }</a>
                                                ${
                                                  repo.description
                                                    ? `<p class="text-sm text-gray-600 mt-1">${repo.description}</p>`
                                                    : ""
                                                }
                                            </div>
                                            <div class="flex items-center space-x-2 text-sm text-gray-500">
                                                <span><i class="fas fa-star mr-1"></i>${
                                                  repo.stargazers_count
                                                }</span>
                                                <span><i class="fas fa-code-branch mr-1"></i>${
                                                  repo.forks_count
                                                }</span>
                                            </div>
                                        </div>
                                    </div>
                                `
                                    )
                                    .join("")
                                : `<div class="bg-white rounded p-3 shadow-sm text-center text-gray-500">
                                    <p>No repositories</p>
                                </div>`
                            }
                        </div>
                    </div>
                    
                    <!-- Followers -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Followers</h3>
                        <div class="space-y-3">
                            ${
                              followers.length > 0
                                ? followers
                                    .slice(0, 5)
                                    .map(
                                      (follower) => `
                                    <div class="bg-white rounded p-3 shadow-sm flex items-center">
                                        <img src="${follower.avatar_url}" alt="${follower.login}" 
                                             class="w-8 h-8 rounded-full mr-3">
                                        <div>
                                            <a href="${follower.html_url}" target="_blank" 
                                               class="font-medium text-gray-900 hover:text-indigo-600">${follower.login}</a>
                                        </div>
                                    </div>
                                `
                                    )
                                    .join("")
                                : `<div class="bg-white rounded p-3 shadow-sm text-center text-gray-500">
                                    <p>No followers</p>
                                </div>`
                            }
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

  profileContent.innerHTML = profileHTML;
  profileSection.classList.remove("hidden");

  // Smooth scroll to profile section
  profileSection.scrollIntoView({ behavior: "smooth" });
}

// Recent Searches functionality
function saveToRecentSearches(username, profileData) {
  // Only save searches for logged-in users
  if (!currentUser) return;

  // Initialize window.recentSearches if it doesn't exist
  if (!window.recentSearches) {
    window.recentSearches = [];
  }

  const search = {
    username: username,
    avatar: profileData.avatar_url,
    name: profileData.name || username,
    timestamp: new Date().toISOString(),
  };

  // Remove if already exists
  window.recentSearches = window.recentSearches.filter(
    (s) => s.username !== username
  );

  // Add to beginning
  window.recentSearches.unshift(search);

  // Keep only last 6 searches
  if (window.recentSearches.length > 6) {
    window.recentSearches = window.recentSearches.slice(0, 6);
  }

  // No longer saving to localStorage since we're using the database
  // for user-specific search history

  displayRecentSearches();

  // Save to database
  saveSearchToDatabase(username, profileData);
}

function loadRecentSearches() {
  // If user is logged in, load from database instead
  if (currentUser) {
    loadUserSearchHistory();
  } else {
    // Clear recent searches when no user is logged in
    window.recentSearches = [];
    displayRecentSearches();

    // Make sure search section and recent searches are hidden
    const searchSection = document.getElementById("search");
    const recentSearchesSection = document.getElementById("recentSearches");
    const loginFooter = document.getElementById("loginFooter");

    searchSection.classList.add("hidden");
    recentSearchesSection.classList.add("hidden");
    loginFooter.classList.remove("hidden");
  }
}

// Global variable to track if we're showing all searches or just the first 3
let showAllSearches = false;

function displayRecentSearches() {
  const container = document.getElementById("recentSearchesList");

  // Initialize window.recentSearches if it doesn't exist
  if (!window.recentSearches) {
    window.recentSearches = [];
  }

  if (window.recentSearches.length === 0) {
    container.innerHTML =
      '<p class="text-gray-500 col-span-full text-center">No recent searches</p>';
    return;
  }
  
  // Ensure uniqueness of search cards by username
  const uniqueSearches = [];
  const usernameSet = new Set();
  
  window.recentSearches.forEach(search => {
    if (!usernameSet.has(search.username)) {
      usernameSet.add(search.username);
      uniqueSearches.push(search);
    }
  });
  
  // Update the recentSearches array with unique searches
  window.recentSearches = uniqueSearches;

  // Determine which searches to display based on showAllSearches flag
  const searchesToDisplay = showAllSearches
    ? window.recentSearches
    : window.recentSearches.slice(0, 3);

  const searchesHTML = searchesToDisplay
    .map(
      (search) => `
        <div class="bg-white rounded-lg shadow-sm p-4 hover:shadow-md transition-shadow relative">
            <div class="flex items-center space-x-3" onclick="searchRecentUser('${search.username}')" style="cursor: pointer;">
                <img src="${search.avatar}" alt="${
        search.name
      }" class="w-12 h-12 rounded-full">
                <div class="flex-1">
                    <h4 class="font-medium text-gray-900">${search.name}</h4>
                    <p class="text-sm text-gray-600">@${search.username}</p>
                    <p class="text-xs text-gray-500">${formatDate(
                      search.timestamp
                    )}</p>
                </div>
            </div>
            <button 
                class="absolute top-2 right-2 text-gray-400 hover:text-red-500 transition-colors" 
                onclick="event.stopPropagation(); deleteSearchHistory('${search.username}')">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `
    )
    .join("");

  // Add View More/View Less button if there are more than 3 searches
  let buttonHTML = "";
  if (window.recentSearches.length > 3) {
    buttonHTML = `
            <div class="col-span-full text-center mt-4">
                <button id="toggleSearchesBtn" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition-colors">
                    ${showAllSearches ? "View Less" : "View More"}
                </button>
            </div>
        `;
  }

  container.innerHTML = searchesHTML + buttonHTML;

  // Add event listener to the button if it exists
  const toggleBtn = document.getElementById("toggleSearchesBtn");
  if (toggleBtn) {
    toggleBtn.addEventListener("click", function () {
      showAllSearches = !showAllSearches;
      displayRecentSearches();
    });
  }
}

function searchRecentUser(username) {
  // Check if user is logged in
  if (!currentUser) {
    showNotification("Please log in to search GitHub profiles", "info");
    showModal("loginModal");
    return;
  }
  
  document.getElementById("username").value = username;
  searchProfile();
}

// Database functions
async function saveSearchToDatabase(username, profileData) {
  try {
    await fetch("api/search_history.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        user_id: currentUser.id,
        github_username: username,
        profile_data: JSON.stringify(profileData),
      }),
    });
  } catch (error) {
    console.error("Error saving search to database:", error);
  }
}

// Utility functions
function showLoading(show) {
  const button = document.querySelector('button[onclick="searchProfile()"]');
  if (show) {
    button.innerHTML =
      '<i class="fas fa-spinner fa-spin mr-2"></i>Searching...';
    button.disabled = true;
  } else {
    button.innerHTML = '<i class="fab fa-search mr-2"></i>Search';
    button.disabled = false;
  }
}

// Load user's search history from database
async function loadUserSearchHistory() {
  if (!currentUser) {
    // If no user is logged in, clear recent searches
    window.recentSearches = [];
    displayRecentSearches();
    return;
  }

  try {
    const response = await fetch(
      `api/search_history.php?user_id=${currentUser.id}`
    );
    const data = await response.json();

    if (data.success && data.searches && data.searches.length > 0) {
      // Convert database searches to local format
      window.recentSearches = data.searches.map((search) => ({
        username: search.github_username,
        avatar: search.avatar_url,
        name: search.name || search.github_username,
        timestamp: search.searched_at,
      }));
      
      // Ensure uniqueness by username (this is also handled in displayRecentSearches,
      // but we do it here as well to keep the data consistent)
      const uniqueSearches = [];
      const usernameSet = new Set();
      
      window.recentSearches.forEach(search => {
        if (!usernameSet.has(search.username)) {
          usernameSet.add(search.username);
          uniqueSearches.push(search);
        }
      });
      
      window.recentSearches = uniqueSearches;
    } else {
      // If no searches found, initialize with empty array
      window.recentSearches = [];
    }

    // Update display with user's search history
    displayRecentSearches();
  } catch (error) {
    console.error("Error loading search history:", error);
    // On error, initialize with empty array
    window.recentSearches = [];
    displayRecentSearches();
  }
}

function showNotification(message, type = "info") {
  // Create notification element
  const notification = document.createElement("div");
  notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-md shadow-lg ${
    type === "success"
      ? "bg-green-500 text-white"
      : type === "error"
      ? "bg-red-500 text-white"
      : "bg-blue-500 text-white"
  }`;
  notification.textContent = message;

  document.body.appendChild(notification);

  // Remove after 3 seconds
  setTimeout(() => {
    notification.remove();
  }, 3000);
}

// Function to delete a search history item
async function deleteSearchHistory(username) {
  if (!currentUser) {
    showNotification('You must be logged in to delete search history', 'error');
    return;
  }
  
  try {
    // Remove from local array
    window.recentSearches = window.recentSearches.filter(search => search.username !== username);
    
    // Update UI immediately
    displayRecentSearches();
    
    // Delete from database
    const response = await fetch('api/delete_search.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        user_id: currentUser.id,
        github_username: username
      })
    });
    
    const data = await response.json();
    
    if (data.success) {
      showNotification('Search history deleted successfully', 'success');
    } else {
      showNotification('Error deleting search history: ' + data.message, 'error');
    }
  } catch (error) {
    console.error('Error deleting search history:', error);
    showNotification('Error deleting search history', 'error');
  }
}

function formatDate(dateString) {
  const date = new Date(dateString);
  const now = new Date();
  const diffInHours = Math.floor((now - date) / (1000 * 60 * 60));

  if (diffInHours < 1) return "Just now";
  if (diffInHours < 24) return `${diffInHours}h ago`;
  if (diffInHours < 168) return `${Math.floor(diffInHours / 24)}d ago`;
  return date.toLocaleDateString();
}
