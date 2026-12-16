(() => {
  'use strict';
  const stories = [...document.querySelectorAll('[data-story]')];
  const toc = [...document.querySelectorAll('.pf-toc-link')];
  const collection = document.getElementById('pf-collection-items');
  if (collection && stories.length) {
    const dialog = document.getElementById('pf-image-dialog');
    const preview = document.getElementById('pf-preview');
    const source = document.querySelector('.pf-toc .pf-source');
    const mobile = matchMedia('(max-width: 900px)');
    const element = (tag, text, cls) => {
      const el = document.createElement(tag);
      if (text) el.textContent = text;
      if (cls) el.className = cls;
      return el;
    };

    function webUrl(value) {
      if (!value?.trim()) return null;
      try {
        const url = new URL(value, document.baseURI);
        return ['http:', 'https:'].includes(url.protocol) ? url : null;
      } catch { return null; }
    }

    function openPreview(record) {
      const {kind, title, url} = record;
      const media = element(kind === 'pdf' ? 'iframe' : kind);
      if (kind === 'img') {
        media.id = 'pf-full-image';
        media.alt = title;
      } else if (kind === 'pdf') {
        media.title = title;
      } else {
        media.controls = true;
        media.preload = 'metadata';
      }
      media.addEventListener('error', () => {
        preview.replaceChildren(element('p', 'Pratinjau tidak tersedia. Coba buka berkas di tab baru.'));
      });
      document.getElementById('pf-open-file').hidden = url.startsWith('data:');
      media.src = url;
      preview.replaceChildren(media);
      document.getElementById('pf-image-caption').textContent = title;
      document.getElementById('pf-open-file').href = record.file || url;
      dialog.showModal();
    }
    dialog.addEventListener('close', () => {
      preview.querySelectorAll('audio,video').forEach(player => player.pause());
      preview.replaceChildren();
    });

    function readRecord(node, section) {
      const figure = node.closest('figure');
      const meta = {...figure?.dataset, ...node.dataset};
      // Read labelled caption lines when the editor did not supply data attributes.
      const caption = figure?.querySelector('figcaption');
      const lines = caption?.innerText?.split(/\n|\s*\|\s*/) || [];
      const fields = {'id':'arsipId','kode arsip':'kodeArsip','pencipta':'pencipta','pengelola':'pengelola',
        'sumber':'sumber','source':'sumber','tanggal':'tanggal','format/jenis':'format','jenis arsip':'jenis'};
      const description = [];
      for (const line of lines) {
        const colon = line.indexOf(':');
        const field = colon > 0 && fields[line.slice(0, colon).trim().toLowerCase()];
        if (typeof field === 'string') meta[field] ||= line.slice(colon + 1).trim();
        else description.push(line.trim());
      }
      const raw = node.getAttribute('href') || node.getAttribute('src') ||
        node.querySelector('source[src]')?.getAttribute('src') || node.getAttribute('data');
      const inlinePhoto = node.matches('img') && /^data:image\/(?:png|jpeg|webp|gif);base64,/i.test(raw);
      const url = inlinePhoto ? new URL(raw) : webUrl(raw);
      if (!url || raw.startsWith('#')) return;
      const ext = inlinePhoto ? '' : url.pathname.split('.').pop().toLowerCase();
      const label = meta.title || node.title || node.textContent.trim() ||
        description.join(' ').trim() || node.alt || '';
      const hint = [meta.collection, label, inlinePhoto ? '' : url.pathname].join(' ');
      let kind = 'link', type;
      if (meta.collection === 'Linimasa') type = 'Linimasa';
      else if (meta.collection === 'Dokumen' || ext === 'pdf' || /page-flipbook/.test(url.pathname) || node.type === 'application/pdf') {
        kind = 'pdf';
        type = /notula|risalah/i.test(hint) ? 'Notula resmi' : 'Dokumen PDF';
      } else if (node.matches('audio') || /^(mp3|wav|m4a|aac|oga|ogg|flac)$/.test(ext)) {
        kind = 'audio';
        type = /pidato/i.test(hint) ? 'Rekaman pidato' : 'Rekaman audio';
      } else if (node.matches('video') || /^(mp4|webm|mov|ogv)$/.test(ext)) {
        kind = 'video';
        type = 'Rekaman video';
      } else if (/pameran|virtual tour|exhibition/i.test(hint) && !node.matches('img')) type = 'Pameran virtual';
      else if (node.matches('img') || /^(jpe?g|png|webp|gif|avif)$/.test(ext)) {
        kind = 'img';
        type = 'Foto bersejarah';
      } else if (/(^|\.)(youtube(-nocookie)?\.com|youtu\.be|vimeo\.com)$/.test(url.hostname)) type = 'Rekaman video';
      else if (/arsip|khazanah|inventaris|katalog|notula|dokumen/i.test(hint) || meta.collection || node.matches('iframe')) type = 'Sumber arsip';
      else return;

      return {
        kind, type: meta.jenis || type, url: url.href, file: webUrl(meta.file)?.href,
        title: label || type + ' · ' + section.dataset.title, meta
      };
    }

    function entries(section) {
      const records = new Map();
      const nodes = section.querySelectorAll('.pf-story-body :is(img,a[href],audio,video,iframe,embed,object), a[data-collection]');
      for (const node of nodes) {
        if (node.closest('audio,video,object') && !node.matches('audio,video,object')) continue;
        const record = readRecord(node, section);
        if (!record) continue;
        if (node.matches('img') && node.closest('a[href]') && readRecord(node.closest('a'), section)) continue;
        const key = record.file || record.url;
        if (!records.has(key)) records.set(key, record);
        if (node.matches('img') && !node.closest('a,button')) {
          node.tabIndex = 0;
          node.setAttribute('role', 'button');
          node.setAttribute('aria-label', 'Perbesar ' + record.title);
          node.addEventListener('click', () => openPreview(record));
          node.addEventListener('keydown', event => {
            if (['Enter', ' '].includes(event.key)) {
              event.preventDefault();
              openPreview(record);
            }
          });
        }
      }
      return [...records.values()];
    }

    function link(url, title) {
      const anchor = element('a', title);
      anchor.href = url;
      anchor.target = '_blank';
      anchor.rel = 'noopener noreferrer';
      return anchor;
    }

    function card(record, section) {
      const meta = record?.meta || {};
      const item = element('div', '', 'pf-collection-card');
      item.dataset.kind = record?.kind || 'empty';
      const header = element('div', '', 'pf-record-head');
      header.append(element('span', record?.type || section.dataset.title));
      if (meta.arsipId || meta.kodeArsip) header.append(element('small', 'ID: ' + (meta.arsipId || meta.kodeArsip)));
      const title = element('h3', record?.title || 'Maaf, arsip ini belum tersedia.');
      if (!record) item.classList.add('pf-collection-empty');
      const details = element('dl');
      const rows = [['Pencipta', meta.pencipta], ['Pengelola', meta.pengelola]];
      if (meta.tanggal) rows.push(['Tanggal', meta.tanggal]);
      if (meta.format) rows.push(['Format/Jenis', meta.format]);
      if (meta.sumber || !meta.format) rows.push(['Sumber', meta.sumber]);
      for (const [key, value] of rows) details.append(element('dt', key + ':'), element('dd', value || 'Tidak tersedia'));
      const actions = element('div', '', 'pf-record-actions');
      if (record && record.kind !== 'link') {
        const labels = {img:'Lihat foto', pdf:'Baca PDF', audio:'Putar audio', video:'Putar video'};
        const button = element('button', labels[record.kind]);
        button.type = 'button';
        button.setAttribute('aria-label', labels[record.kind] + ' — ' + record.title);
        button.addEventListener('click', () => openPreview(record));
        actions.append(button);
      }
      if (record?.kind === 'link') actions.append(link(record.url, 'Buka ' + record.type.toLowerCase() + ' →'));
      else if (source) actions.append(link(webUrl(meta.khazanah)?.href || source.href, meta.khazanah ? 'Detail Khazanah →' : 'Sumber Khazanah →'));
      item.append(header, title, details, actions);
      return item;
    }

    const groups = stories.map(section => {
      const records = entries(section);
      const disclosure = element('details', '', 'pf-local-collection');
      disclosure.append(element('summary', 'Koleksi arsip (' + records.length + ')'));
      section.append(disclosure);
      const cards = (records.length ? records : [null]).map(record => card(record, section));
      return {section, disclosure, cards};
    });
    let active;
    function select(group, force = false) {
      if (!group || (!force && active === group)) return;
      active = group;
      const {section, cards} = group;
      toc.forEach(a => a.setAttribute('aria-current', String(a.dataset.section === section.id)));
      document.getElementById('pf-collection-title').textContent = section.dataset.title;
      if (!mobile.matches) {
        collection.replaceChildren(...cards);
        collection.closest('aside').scrollTop = 0;
      }
    }
    function layout() {
      if (mobile.matches) groups.forEach(g => g.disclosure.append(...g.cards));
      select(active || groups.find(g => '#' + g.section.id === location.hash) || groups[0], true);
    }
    layout();
    mobile.addEventListener('change', layout);
    toc.forEach(anchor => anchor.addEventListener('click', () => {
      select(groups.find(g => g.section.id === anchor.dataset.section));
    }));
    let queued = false;
    addEventListener('scroll', () => {
      if (queued) return;
      queued = true;
      requestAnimationFrame(() => {
        queued = false;
        let current = groups[0];
        for (const group of groups) {
          if (group.section.getBoundingClientRect().top > 32) break;
          current = group;
        }
        select(current);
      });
    }, {passive: true});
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
