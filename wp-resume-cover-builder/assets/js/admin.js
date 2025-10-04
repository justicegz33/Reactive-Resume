(function(){
  function $(sel, root){ return (root||document).querySelector(sel); }
  function $all(sel, root){ return Array.from((root||document).querySelectorAll(sel)); }

  function applyTemplate(template){
    var preview = $('#rccl-preview');
    if(!preview) return;
    preview.classList.remove('template-modern','template-classic','template-compact');
    preview.classList.add('template-' + template);
    preview.dataset.template = template;
    $all('.rccl-template-btn').forEach(function(b){ b.classList.toggle('active', b.dataset.template === template); });
  }

  function setColors(){
    var preview = $('#rccl-preview');
    if(!preview) return;
    preview.style.setProperty('--rccl-primary', $('#rccl-color-primary').value);
    preview.style.setProperty('--rccl-accent', $('#rccl-color-accent').value);
    preview.style.setProperty('--rccl-text', $('#rccl-color-text').value);
  }

  function setTypography(){
    var preview = $('#rccl-preview');
    if(!preview) return;
    preview.style.fontFamily = $('#rccl-font-family').value;
    preview.style.fontSize = $('#rccl-font-size').value + 'px';
  }

  function parseLines(text){
    return text.split(/\n+/).map(function(s){return s.trim();}).filter(Boolean);
  }

  function parseSkills(text){
    return text.split(/[,\n]+/).map(function(s){return s.trim();}).filter(Boolean);
  }

  function updateResume(data){
    $('#rccl-name').textContent = data.fullName || '';
    $('#rccl-job').textContent = data.jobTitle || '';
    $('#rccl-contact').textContent = [data.email, data.phone, data.location, data.website].filter(Boolean).join(' • ');
    $('#rccl-summary').textContent = data.summary || '';
    var expList = $('#rccl-exp-list');
    expList.innerHTML = '';
    parseLines(data.experience || '').forEach(function(line){
      var li = document.createElement('li'); li.textContent = line; expList.appendChild(li);
    });
    var eduList = $('#rccl-edu-list');
    eduList.innerHTML = '';
    parseLines(data.education || '').forEach(function(line){
      var li = document.createElement('li'); li.textContent = line; eduList.appendChild(li);
    });
    var skillList = $('#rccl-skill-list');
    skillList.innerHTML = '';
    parseSkills(data.skills || '').forEach(function(s){
      var li = document.createElement('li'); li.textContent = s; skillList.appendChild(li);
    });
  }

  function updateCover(data){
    $('#rccl-cl-sender-name').textContent = data.fullName || '';
    $('#rccl-cl-sender-contact').textContent = [data.email, data.phone, data.location].filter(Boolean).join(' • ');
    $('#rccl-cl-date').textContent = data.clDate || '';
    $('#rccl-cl-recipient-name').textContent = data.clRecipientName || '';
    $('#rccl-cl-company').textContent = data.clCompany || '';
    $('#rccl-cl-recipient-address').textContent = (data.clRecipientAddress || '').replace(/\n/g, '\n');
    $('#rccl-cl-greeting').textContent = data.clGreeting || '';
    $('#rccl-cl-body').textContent = data.clBody || '';
    $('#rccl-cl-closing').textContent = data.clClosing || '';
    $('#rccl-cl-signature').textContent = data.clSignature || '';
  }

  function gatherData(){
    var data = {};
    $all('.rccl-form input, .rccl-form textarea, .rccl-form select').forEach(function(el){
      var key = el.getAttribute('data-key');
      if(!key) return;
      data[key] = el.value;
    });
    return data;
  }

  function bindInputs(){
    document.addEventListener('input', function(e){
      var el = e.target;
      if(!el.matches('.rccl-form input, .rccl-form textarea, .rccl-form select')) return;
      var data = gatherData();
      updateResume(data);
      updateCover(data);
    });
  }

  function bindTabs(){
    $all('.rccl-tab').forEach(function(btn){
      btn.addEventListener('click', function(){
        $all('.rccl-tab').forEach(function(b){ b.classList.remove('active'); });
        btn.classList.add('active');
        var tab = btn.dataset.tab;
        $all('.rccl-form').forEach(function(f){ f.style.display = (f.dataset.form === tab) ? '' : 'none'; });
        var preview = $('#rccl-preview');
        preview.dataset.mode = tab;
        $('#rccl-preview-resume').style.display = (tab === 'resume') ? '' : 'none';
        $('#rccl-preview-cover').style.display = (tab === 'cover') ? '' : 'none';
      });
    });
  }

  function bindToolbar(){
    $all('.rccl-template-btn').forEach(function(btn){
      btn.addEventListener('click', function(){ applyTemplate(btn.dataset.template); });
    });
    ['rccl-color-primary','rccl-color-accent','rccl-color-text'].forEach(function(id){
      var el = document.getElementById(id); if(el) el.addEventListener('input', setColors);
    });
    document.getElementById('rccl-font-family').addEventListener('change', setTypography);
    document.getElementById('rccl-font-size').addEventListener('input', setTypography);

    var pdfBtn = document.getElementById('rccl-download-pdf');
    if(pdfBtn){
      pdfBtn.addEventListener('click', function(){
        window.print();
      });
    }
  }

  function init(){
    var data = gatherData();
    updateResume(data);
    updateCover(data);
    bindInputs();
    bindTabs();
    bindToolbar();
    setColors();
    setTypography();
  }

  if(document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else { init(); }
})();
