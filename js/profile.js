// Profile page functionality

document.addEventListener('DOMContentLoaded', function() {
    loadUserProfile();
    setupProfileForm();
    setupAvatarUpload();
});

function loadUserProfile() {
    fetch('profile.php?action=get_profile')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                const user = data.data;
                
                // Populate form
                document.getElementById('display_name').value = user.display_name || '';
                document.getElementById('major').value = user.major || '';
                document.getElementById('bio').value = user.bio || '';
                
                // Update avatar
                const avatarUrl = user.avatar_url || 'https://via.placeholder.com/150';
                const avatarImg = document.getElementById('avatarImg');
                const previewAvatar = document.getElementById('previewAvatar');
                
                if (avatarImg) avatarImg.src = avatarUrl;
                if (previewAvatar) previewAvatar.src = avatarUrl;
                
                // Update preview
                updateProfilePreview(user);
            }
        })
        .catch(error => {
            console.error('Error loading profile:', error);
            showMessage('profileMessage', 'Error loading profile', 'error');
        });
}

function setupProfileForm() {
    const form = document.getElementById('profileForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            updateProfile();
        });
    }
}

function updateProfile() {
    const display_name = document.getElementById('display_name').value;
    const major = document.getElementById('major').value;
    const bio = document.getElementById('bio').value;
    const avatar_url = document.getElementById('avatarImg').src;
    
    if (!display_name) {
        showMessage('profileMessage', 'Display name is required', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'update_profile');
    formData.append('display_name', display_name);
    formData.append('major', major);
    formData.append('bio', bio);
    formData.append('avatar_url', avatar_url);
    
    fetch('profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('profileMessage', 'Profile updated successfully!', 'success');
            loadUserProfile();
        } else {
            showMessage('profileMessage', data.message || 'Failed to update profile', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('profileMessage', 'Error updating profile', 'error');
    });
}

function setupAvatarUpload() {
    const fileInput = document.getElementById('avatarFile');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                
                // Validate file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    showMessage('profileMessage', 'File size must be less than 2MB', 'error');
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    const avatarImg = document.getElementById('avatarImg');
                    const previewAvatar = document.getElementById('previewAvatar');
                    
                    if (avatarImg) avatarImg.src = e.target.result;
                    if (previewAvatar) previewAvatar.src = e.target.result;
                    
                    uploadAvatar(file);
                };
                reader.readAsDataURL(file);
            }
        });
    }
}

function uploadAvatar(file) {
    const formData = new FormData();
    formData.append('action', 'upload_avatar');
    formData.append('avatar', file);
    
    fetch('profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('profileMessage', 'Avatar uploaded successfully!', 'success');
        } else {
            showMessage('profileMessage', data.message || 'Failed to upload avatar', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('profileMessage', 'Error uploading avatar', 'error');
    });
}

function updateProfilePreview(user) {
    document.getElementById('previewName').textContent = user.display_name || 'Your Name';
    
    const majorEl = document.getElementById('previewMajor');
    if (user.major) {
        majorEl.textContent = user.major;
        majorEl.style.display = 'block';
    } else {
        majorEl.style.display = 'none';
    }
    
    const bioEl = document.getElementById('previewBio');
    if (user.bio) {
        bioEl.textContent = user.bio;
        bioEl.style.display = 'block';
    } else {
        bioEl.style.display = 'none';
    }
}

// Update preview in real-time
const displayNameInput = document.getElementById('display_name');
const majorInput = document.getElementById('major');
const bioInput = document.getElementById('bio');

if (displayNameInput) {
    displayNameInput.addEventListener('input', function() {
        document.getElementById('previewName').textContent = this.value || 'Your Name';
    });
}

if (majorInput) {
    majorInput.addEventListener('input', function() {
        document.getElementById('previewMajor').textContent = this.value;
    });
}

if (bioInput) {
    bioInput.addEventListener('input', function() {
        document.getElementById('previewBio').textContent = this.value;
    });
}
