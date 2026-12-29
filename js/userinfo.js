document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("userInfoForm");
    const messageBox = document.getElementById("ajaxMessage");

    const nicknameInput = document.getElementById("nickname");
    const avatarInput = document.getElementById("avatar_path");
    const dobInput = document.getElementById("DOB");

    const nicknameDisplay = document.getElementById("nicknameDisplay");
    const avatarDisplay = document.getElementById("avatarDisplay");
    const dobDisplay = document.getElementById("dobDisplay");
    const profileDisplay = document.getElementById("profile-display");

    form.addEventListener("submit", function (event) {
        // validation.js runs first and stops the form when a field is wrong
        if (event.defaultPrevented) {
            return;
        }
        event.preventDefault();
        
        const data = {
            nickname: nicknameInput.value.trim(),
            avatar_path: avatarInput.value.trim(),
            DOB: dobInput.value.trim()
        };

        fetch("update_userinfo.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(data)
        })
        .then(function (response) {
            return response.json();
        })
        .then(function (result) {
            messageBox.textContent = result.message;

            if (result.success) {
                nicknameDisplay.textContent = result.nickname;
                avatarDisplay.textContent = result.avatar_path;
                dobDisplay.textContent = result.DOB;
                profileDisplay.src = result.avatar_path;

                messageBox.style.color = "lime";
            } else {
                messageBox.style.color = "red";
            }
        })
        .catch(function () {
            messageBox.textContent = "An error occurred while sending the request.";
            messageBox.style.color = "red";
        });
    });
});