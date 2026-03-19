// Dashboard functionality

function loadStudents() {
    const studentsSection = document.getElementById('studentsSection');
    const studentsGrid = document.getElementById('studentsGrid');
    
    if (!studentsGrid) return;
    
    studentsGrid.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 20px;">Loading students...</div>';
    studentsSection.style.display = 'block';

    fetch('profile.php?action=get_all_profiles')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                studentsGrid.innerHTML = '';
                
                if (data.data.length === 0) {
                    studentsGrid.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 20px;">No students found yet.</div>';
                    return;
                }
                
                data.data.forEach(student => {
                    const studentCard = createStudentCard(student);
                    studentsGrid.appendChild(studentCard);
                });
            } else {
                studentsGrid.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: red;">Failed to load students.</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            studentsGrid.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: red;">Error loading students.</div>';
        });
}

function createStudentCard(student) {
    const card = document.createElement('div');
    card.className = 'student-card';
    
    const avatarUrl = student.avatar_url || 'https://via.placeholder.com/100';
    const major = student.major ? `<p class="student-major">${student.major}</p>` : '';
    const bio = student.bio ? `<p class="student-bio">${student.bio}</p>` : '<p class="student-bio">No bio yet</p>';
    
    card.innerHTML = `
        <div class="student-header">
            <div class="student-avatar">
                <img src="${avatarUrl}" alt="${student.display_name}">
            </div>
            <div class="student-name">${student.display_name || student.username}</div>
            ${major}
        </div>
        <div class="student-body">
            ${bio}
            <a href="profile.html?view=${student.id}" class="btn btn-primary btn-block">View Profile</a>
        </div>
    `;
    
    return card;
}

// Load and display some students on page load
document.addEventListener('DOMContentLoaded', function() {
    // Could auto-load some students here if desired
});
