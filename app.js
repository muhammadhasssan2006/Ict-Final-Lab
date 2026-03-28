// let currentPage = "home";

// function showPage(pageId, direction) {
//   if (currentPage === pageId) return;

//   const currentEl = document.getElementById(currentPage);
//   const nextEl = document.getElementById(pageId);

//   currentEl.classList.remove("active");
//   nextEl.classList.remove("from-home", "from-login", "from-signup");

//   if (direction) nextEl.classList.add(direction);

//   requestAnimationFrame(() => {
//     requestAnimationFrame(() => {
//       nextEl.classList.add("active");
//       currentPage = pageId;
//     });
//   });
// }
// window.onload = function () {
//   let msg = localStorage.getItem("toast");

//   if (msg) {
//     toastr.success(msg);

//     localStorage.removeItem("toast");
//   }
// };