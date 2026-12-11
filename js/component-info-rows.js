const infoRows = document.querySelectorAll('.info-rows');
// Reduce each info row circle's opacity by 0.3.
infoRows.forEach((infoRow) => {
  const svgCircles = infoRow.querySelectorAll('.info-row-circle');

  svgCircles.forEach((svgCircle, index) => {
    svgCircle.style.opacity = Math.max(0, 1 - (index * 0.15));
  });
});