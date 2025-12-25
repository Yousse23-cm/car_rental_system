/* ===== POPUP ELEMENTS ===== */
const popup = document.getElementById("popup");
const popupTitle = document.getElementById("popupTitle");
const popupMessage = document.getElementById("popupMessage");
const popupBtn = document.getElementById("popupBtn");

// وظيفة إظهار الرسالة (Popup)
function showPopup(title, message) {
  if(popup) {
    popupTitle.textContent = title;
    popupMessage.textContent = message;
    popup.style.display = "flex";
  }
}

// زر الـ OK في الـ Popup يحولنا لـ index.php
if(popupBtn) {
    popupBtn.addEventListener("click", function () {
      window.location.href = "index.php"; 
    });
}

// ملاحظة: تم حذف كود (submit) لأن المعالجة الآن تتم بواسطة PHP في الملفات التالية:
// signup_handler.php & login_handler.php