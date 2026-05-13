// Sample data - replace with your real reviews
const reviewsData = [
    { name: "THOMAS BUCKNER", author: "J.A.", days: "3 days ago",
      text: "Thomas is very respectful and knowledgeable. His strength focus approach helps keeping myself grounded.",
      avatar: "https://i.pravatar.cc/60?img=12" },
    { name: "LISA MCCANN", author: "L.E.", days: "3 days ago",
      text: "Lisa is professional, thorough and thoughtful. She made a positive impact in my life.",
      avatar: "https://i.pravatar.cc/60?img=5" },
    { name: "JOHN HIATT", author: "H.A.", days: "2 days ago",
      text: "John is very knowledgeable and has great compassion. Always makes me feel supported and respected.",
      avatar: "https://i.pravatar.cc/60?img=20" },
    { name: "HOPE SCHAFFRICK (LICSW)", author: "P.A.", days: "2 days ago",
      text: "Hope has been very compassionate and supportive. She is helpful and a good listener.",
      avatar: "https://i.pravatar.cc/60?img=8" },
    { name: "MARK ALLEN", author: "S.B.", days: "1 day ago",
      text: "Mark listens carefully and offers great insights. Highly recommended!",
      avatar: "https://i.pravatar.cc/60?img=3" }
  ];
  
  // Group reviews into slides (2 per slide)
  function groupPairs(arr) {
    const grouped = [];
    for (let i = 0; i < arr.length; i += 2) {
      const pair = arr.slice(i, i + 2);
      // if last group has just one item, optionally add a placeholder
      if (pair.length === 1) pair.push(null);
      grouped.push(pair);
    }
    return grouped;
  }
  
  const track = document.querySelector('.track');
  const dotsWrap = document.querySelector('.dots');
  const leftBtn = document.querySelector('.arrow-left');
  const rightBtn = document.querySelector('.arrow-right');
  
  let grouped = groupPairs(reviewsData);
  let current = 0;
  
  // Render slides
  function renderSlides() {
    track.innerHTML = grouped.map(pair => {
      const left = pair[0];
      const right = pair[1];
      return `
        <div class="slide" role="group" aria-label="slide">
          ${renderCard(left, 'left')}
          ${renderCard(right, 'right')}
        </div>`;
    }).join('');
    renderDots();
    update();
  }
  
  function renderCard(data, side){
    if (!data) {
      // placeholder empty card (keeps layout)
      return `<div class="review-card ${side}"></div>`;
    }
    return `
      <div class="review-card ${side}">
        <img class="avatar" src="${data.avatar}" alt="">
        <div class="meta">
          <p class="review-title">LATEST REVIEW FOR:</p>
          <h3 class="review-name">${data.name}</h3>
        </div>
        <p class="review-author">${data.author} wrote ${data.days}:</p>
        <p class="review-text">"${escapeHtml(data.text)}"</p>
      </div>`;
  }
  
  function escapeHtml(str){
    return String(str).replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
  }
  
  // Render dots
  function renderDots(){
    dotsWrap.innerHTML = grouped.map((_, i) =>
      `<span class="dot" data-index="${i}" role="tab" aria-selected="${i===0? 'true':'false'}"></span>`
    ).join('');
    // attach click
    dotsWrap.querySelectorAll('.dot').forEach(d=>{
      d.addEventListener('click', () => {
        current = Number(d.dataset.index);
        update();
      });
    });
  }
  
  // Update transform & active dot
  function update(){
    const slideWidth = track.parentElement.clientWidth; // viewport width
    track.style.transform = `translateX(-${current * 100}%)`;
    dotsWrap.querySelectorAll('.dot').forEach((d,i)=>{
      d.classList.toggle('active', i===current);
      d.setAttribute('aria-selected', i===current ? 'true' : 'false');
    });
    // disable/enable arrows optionally
    leftBtn.disabled = (current === 0);
    rightBtn.disabled = (current === grouped.length - 1);
  }
  
  // next / prev
  leftBtn.addEventListener('click', ()=>{ if (current>0) current--; update(); });
  rightBtn.addEventListener('click', ()=>{ if (current < grouped.length - 1) current++; update(); });
  
  // keyboard support
  document.addEventListener('keydown', (e)=>{
    if(e.key === 'ArrowLeft') leftBtn.click();
    if(e.key === 'ArrowRight') rightBtn.click();
  });
  
  // init
  renderSlides();
  
  // OPTIONAL: autoplay - uncomment to enable
   setInterval(()=>{ current = (current + 1) % grouped.length; update(); }, 6000);
  