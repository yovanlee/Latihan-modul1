function openCurtain() {
  document.querySelector(".left").classList.add("open-left");
  document.querySelector(".right").classList.add("open-right");

  setTimeout(() => {
    document.getElementById("curtain").classList.add("fade-out");
  }, 1500);

  setTimeout(() => {
    document.getElementById("curtain").style.display = "none";
    document.querySelector(".content").style.display = "block";
    document.body.style.overflow = "auto";
  }, 2200);
}

setTimeout(() => {
  document.getElementById("curtain").style.display = "none";
  const content = document.querySelector(".content");
  content.style.display = "block";
  
  // Trigger animasi fade-in
  setTimeout(() => {
    content.classList.add("show");
  }, 50);

  document.body.style.overflow = "auto";
}, 2200);
