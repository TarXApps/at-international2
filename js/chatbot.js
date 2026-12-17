/* A.T International helper chatbot: answers common questions from site information and passes enquiries to the team by email (chat.php). */
(function(){
  'use strict';
  var root=document.createElement('div');root.className='atc';
  root.innerHTML=
    '<div class="atc-nudge" id="atcNudge">Hi! Need help? Ask us anything.</div>'+
    '<button class="atc-launch" id="atcLaunch" aria-label="Open chat" aria-expanded="false"><span class="atc-dot"></span>'+
      '<svg class="atc-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.3A8 8 0 1 1 21 12z"/><path d="M9 11h6M9 14h4"/></svg>'+
      '<svg class="atc-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>'+
    '<section class="atc-win" id="atcWin" role="dialog" aria-label="Chat with A.T International" aria-live="polite">'+
      '<div class="atc-head"><span class="atc-av"><img src="/images/favicon.png" alt=""></span><div><b>A.T International</b><small>Ask us anything</small></div><button class="atc-close" id="atcClose" aria-label="Close chat">&times;</button></div>'+
      '<div class="atc-body" id="atcBody"></div>'+
      '<form class="atc-form" id="atcForm" autocomplete="off" novalidate><input id="atcIn" type="text" placeholder="Type your question..." aria-label="Your message" maxlength="500"><button type="submit" aria-label="Send"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4z"/></svg></button></form>'+
      '<div class="atc-foot">Automated helper. Your details go to our team only. <a href="/privacy-policy.html">Privacy</a></div>'+
    '</section>';
  document.body.appendChild(root);

  var $=function(i){return document.getElementById(i)},body=$('atcBody'),inp=$('atcIn'),form=$('atcForm'),launch=$('atcLaunch'),nudge=$('atcNudge');
  var MENU=['Our services','Portfolio','How we work','Pricing','Talk to our team'];
  var lead=null,started=false,busy=false;

  var KB=[
    {k:/\b(hi|hello|hey|salam|salaam|namaste|good (morning|afternoon|evening))\b/,a:function(){return 'Hello! I can tell you about our services, projects and how we work, or pass your enquiry to the team. What would you like to know?'},q:MENU},
    {k:/\b(service|offer|what (do|can) you|do you do|provide)\b/,a:'We offer six services: <b>Software Development</b>, <b>Mobile App Development</b> (on request), <b>Digital Marketing</b>, <b>Cloud Solutions</b> (on request), <b>Web Design</b> and <b>IT Consulting</b>. Which one would you like to hear about?',q:['Software','Mobile apps','Digital marketing','Cloud','Web design','IT consulting']},
    {k:/\b(software|web app|web application|enterprise|custom)\b/,a:'<b>Software Development:</b> custom web applications and enterprise systems built around how your business works.',q:['Talk to our team','Our services']},
    {k:/\b(mobile|ios|android|apps?)\b/,a:'<b>Mobile App Development:</b> native and cross-platform apps for iOS and Android. This is available on request, so tell us what you need.',q:['Talk to our team','Our services']},
    {k:/\b(marketing|seo|social|ads?|growth|online presence)\b/,a:'<b>Digital Marketing:</b> data-driven strategies to grow your online presence and engagement.',q:['Talk to our team','Our services']},
    {k:/\b(cloud|aws|azure|google cloud|hosting|migration|infrastructure)\b/,a:'<b>Cloud Solutions:</b> scalable infrastructure and migration for AWS, Azure and Google Cloud. Available on request.',q:['Talk to our team','Our services']},
    {k:/\b(web ?design|website|web site|landing page|responsive|redesign)\b/,a:'<b>Web Design:</b> responsive websites designed to turn visitors into customers.',q:['See our work','Talk to our team']},
    {k:/\b(consult|it consulting|advice|guidance|technology)\b/,a:'<b>IT Consulting:</b> technology guidance to support your decisions and streamline operations.',q:['Talk to our team','Our services']},
    {k:/\b(portfolio|work|projects?|examples?|clients?|case stud)/,a:'Here are some products we have designed and built:<br>&bull; <a href="https://www.smdsummit2026.in/" target="_blank" rel="noopener">SMD Summit 2026</a> (event website)<br>&bull; <a href="https://digitalfinds.live/" target="_blank" rel="noopener">DigitalFinds Store</a><br>&bull; <a href="https://shopyfair.in/" target="_blank" rel="noopener">ShopyFair</a> (e-commerce)<br>&bull; <a href="https://hiringbot.online/" target="_blank" rel="noopener">HiringBot</a> (AI resume tool)<br>&bull; <a href="https://mulchsoilgravel.online/" target="_blank" rel="noopener">Mulch &amp; Soil Calculator</a><br>More are in the <a href="/#portfolio">Portfolio</a> section.',q:['Talk to our team','Our services']},
    {k:/\b(how (do|does|will)|process|steps?|work with|workflow|start|begin|get started|timeline)\b/,a:'It is four simple steps: <b>1. Idea</b> (you tell us what you need, we listen first), <b>2. Design</b> (we plan and design with you), <b>3. Build</b> (we code, test and refine), <b>4. Launch</b> (it goes live and we stay for support).',q:['Talk to our team','Pricing']},
    {k:/\b(price|pricing|cost|quote|quotation|budget|rate|charges?|how much|fee)\b/,a:'Every project is different, so we quote after understanding your needs. Share a few details and the team will get back to you with a quote.',q:['Talk to our team']},
    {k:/\b(where|location|address|based|office|india|kashmir|srinagar|country|countries)\b/,a:'We are based in <b>Srinagar, Kashmir, India</b> and work with businesses in the <b>USA, Saudi Arabia and Oman</b>.',q:['Contact details','Talk to our team']},
    {k:/\b(contact|phone|call|number|email|mail|whatsapp|reach)\b/,a:'You can reach us at <a href="tel:+916005561058">+91 60055 61058</a> or <a href="mailto:info@atinternational.online">info@atinternational.online</a>. Or leave your details here and the team will contact you.',q:['Talk to our team']},
    {k:/\b(about|who are you|company|a\.?t\.? international)\b/,a:'A.T International is a digital solutions company. We work with businesses in the USA, Saudi Arabia and Oman to plan, design, build and grow their digital products.',q:['Our services','Talk to our team']},
    {k:/\b(thanks|thank you|thx|great|ok(ay)?|cool)\b/,a:'You are welcome! Anything else I can help with?',q:MENU},
    {k:/\b(bye|goodbye)\b/,a:'Thanks for visiting A.T International. Have a great day!',q:[]}
  ];
  var MAP={'our services':'service','software':'software','mobile apps':'mobile','digital marketing':'marketing','cloud':'cloud','web design':'web design','it consulting':'consulting','portfolio':'portfolio','see our work':'portfolio','how we work':'how does it work','pricing':'pricing','contact details':'contact'};

  function scroll(){body.scrollTop=body.scrollHeight}
  function add(html,cls){var d=document.createElement('div');d.className='atc-m '+cls;d.innerHTML=html;body.appendChild(d);scroll();return d}
  function qr(list){if(!list||!list.length)return;var w=document.createElement('div');w.className='atc-qr';list.forEach(function(t){var b=document.createElement('button');b.type='button';b.textContent=t;b.addEventListener('click',function(){w.remove();say(t)});w.appendChild(b)});body.appendChild(w);scroll()}
  function clearQr(){var x=body.querySelectorAll('.atc-qr');for(var i=0;i<x.length;i++)x[i].remove()}
  function bot(html,q,delay){
    busy=true;var t=document.createElement('div');t.className='atc-m atc-bot atc-typing';t.innerHTML='<i></i><i></i><i></i>';body.appendChild(t);scroll();
    setTimeout(function(){t.remove();add(html,'atc-bot');qr(q);busy=false},delay==null?550:delay);
  }
  function esc(s){return s.replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}

  function startLead(topic){
    lead={step:'name',topic:topic||'',name:'',email:''};
    inp.type='text';inp.placeholder='Your name';
    bot('Happy to connect you with our team. First, what is your name?',[]);
  }
  function leadStep(text){
    if(lead.step==='name'){
      lead.name=text.slice(0,80);lead.step='email';inp.type='email';inp.placeholder='Your email address';
      bot('Nice to meet you, '+esc(lead.name)+'. What is your email address?',[]);
    }else if(lead.step==='email'){
      if(!/^\S+@\S+\.\S+$/.test(text)){bot('That email does not look right. Please check it and try again.',[],300);return}
      lead.email=text;lead.step='msg';inp.type='text';inp.placeholder='Tell us about your project';
      bot('Thanks. Tell us briefly about your project or question.',[]);
    }else if(lead.step==='msg'){
      var fd=new FormData();fd.append('name',lead.name);fd.append('email',lead.email);fd.append('topic',lead.topic);fd.append('message',text);fd.append('website','');
      busy=true;var t=document.createElement('div');t.className='atc-m atc-bot atc-typing';t.innerHTML='<i></i><i></i><i></i>';body.appendChild(t);scroll();
      var done=function(ok){
        t.remove();busy=false;lead=null;inp.type='text';inp.placeholder='Type your question...';
        if(ok)add('Thank you! We have received your message and will get back to you soon on the email you gave.','atc-bot');
        else add('Sorry, the message could not be sent. Please email <a href="mailto:info@atinternational.online">info@atinternational.online</a> or call <a href="tel:+916005561058">+91 60055 61058</a>.','atc-bot');
        qr(['Our services','Portfolio']);
      };
      fetch("/chat.php",{method:'POST',body:fd}).then(function(r){return r.json()}).then(function(j){done(!!(j&&j.ok))}).catch(function(){done(false)});
    }
  }
  function say(text){
    text=(text||'').trim();if(!text||busy)return;
    clearQr();add(esc(text),'atc-me');inp.value='';
    if(lead){leadStep(text);return}
    var low=text.toLowerCase();
    if(/talk to|human|team|speak|enquir|inquir|consultation|callback|call me|hire|get in touch|message us/.test(low)&&!/our services/.test(low)){startLead('');return}
    var key=MAP[low]||low;
    for(var i=0;i<KB.length;i++){
      if(KB[i].k.test(key)){var a=KB[i].a;bot(typeof a==='function'?a():a,KB[i].q);return}
    }
    bot('I am not sure I understood that. I can help with our services, projects and how we work, or you can leave your details and our team will reply.',['Our services','Portfolio','Talk to our team']);
  }
  function open(o){
    root.classList.toggle('atc-open',o);launch.setAttribute('aria-expanded',o);launch.setAttribute('aria-label',o?'Close chat':'Open chat');
    nudge.classList.remove('show');
    if(o){
      if(!started){started=true;bot('Hi! I am the A.T International helper. I can answer questions about our services and projects, or pass your enquiry to the team.',MENU,400)}
      setTimeout(function(){inp.focus()},200);
    }
  }
  launch.addEventListener('click',function(){open(!root.classList.contains('atc-open'))});
  $('atcClose').addEventListener('click',function(){open(false);launch.focus()});
  form.addEventListener('submit',function(e){e.preventDefault();say(inp.value)});
  document.addEventListener('keydown',function(e){if(e.key==='Escape'&&root.classList.contains('atc-open'))open(false)});
  // gentle hint once per visit
  try{if(!sessionStorage.getItem('atcHint')){setTimeout(function(){if(!root.classList.contains('atc-open')){nudge.classList.add('show');sessionStorage.setItem('atcHint','1');setTimeout(function(){nudge.classList.remove('show')},6000)}},8000)}}catch(e){}
})();
