// header scrolled
// let nav = document.querySelector(".header");
// window.onscroll = function () {
//   if (document.documentElement.scrollTop > 50) {
//     nav.classList.add("header-scrolled");
//   }
//   else {
//     nav.classList.remove("header-scrolled");
//   }
// }




window.addEventListener("scroll", function(){
    var header = this.document.querySelector("nav");
    header.classList.toggle("header-scrolled", window.scrollY > 50)
})





let navbar = document.querySelector('.header .navbar')

document.querySelector('#menu-btn').onclick = () => {
    navbar.classList.add('active')
}

document.querySelector('#close-navbar').onclick = () => {
    navbar.classList.remove('active')
}



