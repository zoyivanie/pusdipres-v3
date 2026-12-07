(() => {
  'use strict';
  const stories = [...document.querySelectorAll('[data-story]')];
  const toc = [...document.querySelectorAll('.pf-toc-link')];
  const collection = document.getElementById('pf-collection-items');
  let activeStory = '';
  function showImage(src, caption) {
    const dialog = document.getElementById('pf-image-dialog');
    document.getElementById('pf-full-image').src = src;
    document.getElementById('pf-full-image').alt = caption;
    document.getElementById('pf-image-caption').textContent = caption;
    if (!dialog.open) dialog.showModal();
  }
  function selectStory(section) {
    if (!section || section.id === activeStory || !collection) return;
    activeStory = section.id;
    toc.forEach(a => a.setAttribute('aria-current', String(a.dataset.section === section.id)));
    document.getElementById('pf-collection-title').textContent = section.dataset.title;
    collection.replaceChildren();
    const images = [...section.querySelectorAll('.pf-story-body img')];
    const documents = [...section.querySelectorAll('[data-collection]')];
    images.forEach((image, index) => {
      const button = document.createElement('button'); button.type = 'button'; button.className = 'pf-collection-card';
      const thumbnail = document.createElement('img'); thumbnail.src = image.currentSrc || image.src; thumbnail.alt = image.alt || `Arsip ${index + 1}`; thumbnail.loading = 'lazy';
      const caption = document.createElement('span'); caption.textContent = image.alt || `Arsip gambar ${index + 1}`;
      button.append(thumbnail, caption);button.addEventListener('click', () => showImage(thumbnail.src, caption.textContent));collection.append(button);
    });
    documents.forEach(documentLink => { const link=document.createElement('a');link.href=documentLink.href;link.target='_blank';link.rel='noopener';link.className='pf-collection-card';link.textContent=documentLink.textContent;collection.append(link); });
    if (!images.length && !documents.length) { const empty=document.createElement('p');empty.className='pf-collection-empty';empty.textContent='Belum ada koleksi terlampir pada bagian ini.';collection.append(empty); }
  }
  if (stories.length) {
    selectStory(stories.find(s => '#'+s.id === location.hash) || stories[0]);
    toc.forEach(link => link.addEventListener('click', () => selectStory(document.getElementById(link.dataset.section))));
    let queued = false;
    addEventListener('scroll', () => {
      if (queued) return;queued = true;
      requestAnimationFrame(() => {
        queued = false;let current = stories[0];
        for (const section of stories) { if (section.getBoundingClientRect().top <= 160) current = section; else break; }
        selectStory(current);
      });
    }, { passive: true });
    document.querySelectorAll('.pf-story-body img').forEach(img => { img.tabIndex=0;img.setAttribute('role','button');img.setAttribute('aria-label',img.alt ? `Perbesar: ${img.alt}` : 'Perbesar gambar arsip');img.addEventListener('click',()=>showImage(img.src,img.alt || 'Gambar arsip'));img.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();showImage(img.src,img.alt || 'Gambar arsip');}}); });
  }
  const calendar = document.getElementById('pf-calendar');
  if (calendar) {
    const input = document.getElementById('tanggal_kunjungan');
    const todayParts = new Intl.DateTimeFormat('en-CA',{timeZone:'Asia/Jakarta',year:'numeric',month:'2-digit',day:'2-digit'}).formatToParts(new Date());
    const part = type => Number(todayParts.find(p => p.type === type).value);
    const today = new Date(part('year'),part('month')-1,part('day'));
    const tomorrow = new Date(today);tomorrow.setDate(today.getDate()+1);
    const iso = date => `${date.getFullYear()}-${String(date.getMonth()+1).padStart(2,'0')}-${String(date.getDate()).padStart(2,'0')}`;
    const parse = value => {if(!/^\d{4}-\d{2}-\d{2}$/.test(value))return null;const [y,m,d]=value.split('-').map(Number);const result=new Date(y,m-1,d);return iso(result)===value?result:null;};
    let month = new Date(today.getFullYear(),today.getMonth(),1);let events = [];
    input.min = iso(tomorrow);
    const valid = date => date && date > today && date.getDay() !== 0 && date.getDay() !== 6;
    if (input.value && valid(parse(input.value))) {const restored=parse(input.value);month = new Date(restored.getFullYear(),restored.getMonth(),1);}
    const eventDate = event => typeof event.start === 'string' ? event.start.slice(0,10) : '';
    function showDay() {
      const selected=parse(input.value);document.getElementById('pf-date-label').textContent=selected ? new Intl.DateTimeFormat('id-ID',{dateStyle:'full'}).format(selected) : 'Belum ada tanggal dipilih.';
      const list=document.getElementById('pf-day-events');list.replaceChildren();
      events.filter(event=>eventDate(event)===input.value).forEach(event=>{const li=document.createElement('li');li.textContent=String(event.title || 'Kegiatan terjadwal');list.append(li);});
    }
    function render() {
      calendar.replaceChildren();document.getElementById('pf-month').textContent=new Intl.DateTimeFormat('id-ID',{month:'long',year:'numeric'}).format(month);
      const offset=(month.getDay()+6)%7;const days=new Date(month.getFullYear(),month.getMonth()+1,0).getDate();
      for(let i=0;i<42;i++) {
        const day=i-offset+1;
        if(day<1||day>days){const blank=document.createElement('span');blank.setAttribute('aria-hidden','true');calendar.append(blank);continue;}
        const date=new Date(month.getFullYear(),month.getMonth(),day);const value=iso(date);const button=document.createElement('button');button.type='button';button.textContent=String(day);button.disabled=!valid(date);button.dataset.date=value;button.setAttribute('aria-pressed',String(input.value===value));button.setAttribute('aria-label',new Intl.DateTimeFormat('id-ID',{dateStyle:'full'}).format(date));
        if(events.some(e=>eventDate(e)===value))button.classList.add('has-event');
        button.addEventListener('click',()=>{input.value=value;input.setCustomValidity('');render();showDay();});calendar.append(button);
      }
      document.getElementById('pf-prev-month').disabled=month.getFullYear()===today.getFullYear()&&month.getMonth()===today.getMonth();
    }
    document.getElementById('pf-prev-month').addEventListener('click',()=>{month=new Date(month.getFullYear(),month.getMonth()-1,1);render();});
    document.getElementById('pf-next-month').addEventListener('click',()=>{month=new Date(month.getFullYear(),month.getMonth()+1,1);render();});
    input.addEventListener('change',()=>{const selected=parse(input.value);input.setCustomValidity(selected&&!valid(selected)?'Pilih hari kerja setelah hari ini.':'');if(selected){month=new Date(selected.getFullYear(),selected.getMonth(),1);}render();showDay();});
    document.getElementById('pf-visit-form').addEventListener('submit',event=>{if(!valid(parse(input.value))){event.preventDefault();input.setCustomValidity('Pilih hari kerja setelah hari ini.');input.reportValidity();}});
    const purpose=document.getElementById('kegiatan_kunjungan');const other=document.getElementById('pf-other-purpose');const extra=document.getElementById('tujuan_lainnya');
    function toggleOther(){const selected=purpose.value==='lainnya';other.hidden=!selected;extra.required=selected;extra.disabled=!selected;}
    purpose.addEventListener('change',toggleOther);toggleOther();render();showDay();
    fetch(calendar.dataset.eventsUrl,{headers:{Accept:'application/json'},credentials:'same-origin'}).then(response=>{if(!response.ok)throw Error();return response.json();}).then(data=>{if(!Array.isArray(data))throw Error();events=data;render();showDay();document.getElementById('pf-calendar-status').textContent='Jadwal berhasil dimuat. Kuota diperiksa saat pengajuan.';}).catch(()=>{document.getElementById('pf-calendar-status').textContent='Jadwal belum dapat dimuat. Silakan muat ulang atau hubungi petugas untuk konfirmasi.';});
  }
})();
