<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>আপনার অনলাইন স্টোর — প্রেজেন্টেশন | DigiProSoft</title>
<meta name="description" content="DigiProSoft ই-কমার্স প্ল্যাটফর্মের স্লাইড প্রেজেন্টেশন: অনলাইন স্টোর, লোকাল পেমেন্ট, Steadfast ও Pathao কুরিয়ার, ভুয়া অর্ডার থেকে সুরক্ষা আর সাপোর্ট।">
<meta name="robots" content="noindex,follow">
<link rel="canonical" href="{{ route('presentations.ecommerce-platform') }}">
<meta name="theme-color" content="#243b2f">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<style>
  :root {
    --dark: #243b2f;
    --green: #6bb252;
    --green-soft: #eef6ea;
    --orange: #f07b2b;
    --text: #1f2937;
    --muted: #64748b;
    --bg: #f6f7f2;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; }
  body {
    font-family: "Noto Sans Bengali", "Hind Siliguri", "Kohinoor Bangla", "Bangla Sangam MN", system-ui, sans-serif;
    background: #111;
    color: var(--text);
    overflow: hidden;
  }
  a { color: inherit; }

  .deck { position: relative; width: 100vw; height: 100vh; }
  .slide {
    position: absolute; inset: 0;
    display: flex; flex-direction: column; justify-content: center;
    padding: 6vh 7vw;
    background: var(--bg);
    opacity: 0; visibility: hidden;
    transition: opacity .35s ease;
  }
  .slide.active { opacity: 1; visibility: visible; }

  .slide.dark { background: var(--dark); color: #fff; }
  .slide.dark .muted { color: #c9d6cd; }

  .eyebrow {
    display: inline-block; align-self: flex-start;
    font-size: clamp(.8rem, 1.2vw, 1rem); font-weight: 700;
    color: var(--green); background: var(--green-soft);
    padding: .3em .9em; border-radius: 999px; margin-bottom: 1.2rem;
  }
  .dark .eyebrow { background: rgba(107,178,82,.18); }

  h1 { font-size: clamp(2.2rem, 5.2vw, 4.4rem); font-weight: 800; line-height: 1.15; }
  h2 { font-size: clamp(1.7rem, 3.4vw, 2.9rem); font-weight: 800; line-height: 1.2; margin-bottom: 1.4rem; }
  h3 { font-size: clamp(1.05rem, 1.6vw, 1.35rem); font-weight: 700; margin-bottom: .35rem; }
  p, li { font-size: clamp(1rem, 1.55vw, 1.3rem); line-height: 1.6; }
  .lead { font-size: clamp(1.15rem, 2vw, 1.6rem); margin-top: 1.2rem; max-width: 52ch; }
  .muted { color: var(--muted); }
  .accent { color: var(--green); }

  ul.ticks { list-style: none; display: grid; gap: .7rem; }
  ul.ticks li { padding-left: 1.8em; position: relative; }
  ul.ticks li::before {
    content: "✓"; position: absolute; left: 0; top: 0;
    color: #fff; background: var(--green);
    width: 1.25em; height: 1.25em; border-radius: 50%;
    display: grid; place-items: center; font-size: .8em; font-weight: 800;
    margin-top: .3em;
  }

  .split { display: grid; grid-template-columns: 1fr 1.25fr; gap: 4vw; align-items: center; }
  .split.phone { grid-template-columns: 1.3fr .7fr; }
  .shot {
    width: 100%; border-radius: 14px;
    box-shadow: 0 20px 50px rgba(0,0,0,.18), 0 0 0 1px rgba(0,0,0,.06);
    display: block;
  }
  .phone-frame {
    justify-self: center;
    width: min(100%, 300px);
    border: 10px solid #1f2937; border-radius: 34px; overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,.25);
  }
  .phone-frame img { width: 100%; display: block; }

  .grid { display: grid; gap: 1.2rem; }
  .grid.c2 { grid-template-columns: repeat(2, 1fr); }
  .grid.c3 { grid-template-columns: repeat(3, 1fr); }
  .grid.c4 { grid-template-columns: repeat(4, 1fr); }
  .card {
    background: #fff; border-radius: 16px; padding: 1.3rem 1.4rem;
    box-shadow: 0 1px 0 rgba(0,0,0,.04), 0 8px 24px rgba(36,59,47,.07);
  }
  .card p { font-size: clamp(.92rem, 1.25vw, 1.08rem); color: var(--muted); line-height: 1.55; }
  .dark .card { background: rgba(255,255,255,.07); box-shadow: none; }
  .dark .card p { color: #c9d6cd; }
  .icon { font-size: 1.8rem; margin-bottom: .5rem; display: block; }

  .steps { display: grid; grid-template-columns: repeat(5, 1fr); gap: 1rem; counter-reset: step; }
  .steps .card { position: relative; padding-top: 3.2rem; }
  .steps .card::before {
    counter-increment: step; content: counter(step, bengali);
    position: absolute; top: 1rem; left: 1.4rem;
    width: 2rem; height: 2rem; border-radius: 50%;
    background: var(--green); color: #fff; font-weight: 800;
    display: grid; place-items: center;
  }

  .brand { display: flex; align-items: center; margin-bottom: 3rem; }
  .brand .logo { height: clamp(2rem, 3.5vw, 2.8rem); width: auto; display: block; }

  .pill-row { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1.6rem; }
  .pill {
    font-size: clamp(.9rem, 1.3vw, 1.1rem); font-weight: 600;
    padding: .45em 1em; border-radius: 999px;
    background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18);
  }

  .cta-row { display: flex; flex-wrap: wrap; gap: .8rem; margin-top: 2rem; }
  .cta {
    display: inline-block; text-decoration: none; font-weight: 700;
    font-size: clamp(1rem, 1.4vw, 1.15rem);
    padding: .7em 1.4em; border-radius: 999px;
    background: var(--green); color: #fff;
  }
  .cta.ghost { background: transparent; border: 1px solid rgba(255,255,255,.35); }

  .back {
    position: fixed; top: 16px; left: 20px; z-index: 10;
    background: #fff; padding: .45em .9em; border-radius: 999px;
    box-shadow: 0 4px 14px rgba(0,0,0,.15);
  }
  .back .logo-sm { height: 1.4rem; width: auto; display: block; }
  .back:hover { box-shadow: 0 0 0 2px var(--green); }

  .controls {
    position: fixed; bottom: 18px; right: 22px; z-index: 10;
    display: flex; align-items: center; gap: .5rem;
    font-size: .9rem; color: #94a3b8;
  }
  .controls button {
    width: 38px; height: 38px; border-radius: 50%; border: 0; cursor: pointer;
    background: rgba(36,59,47,.85); color: #fff; font-size: 1.1rem;
  }
  .controls button:hover { background: var(--green); }
  .progress { position: fixed; left: 0; bottom: 0; height: 4px; background: var(--green); z-index: 10; transition: width .35s ease; }

  @media (max-width: 900px) {
    body { overflow: auto; background: var(--bg); }
    .deck { height: auto; }
    .slide { position: relative; opacity: 1; visibility: visible; min-height: 100vh; padding: 3.5rem 1.4rem 3rem; }
    .split, .split.phone, .grid.c2, .grid.c3, .grid.c4, .steps { grid-template-columns: 1fr; }
    .controls, .progress { display: none; }
    .back { position: absolute; }
  }

  @media print {
    @page { size: 1280px 720px; margin: 0; }
    body { overflow: visible; background: none; }
    .deck { height: auto; }
    .slide { position: relative; opacity: 1; visibility: visible; width: 1280px; height: 720px; page-break-after: always; break-after: page; }
    .controls, .progress, .back { display: none; }
    * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }
</style>
</head>
<body>
<a class="back" href="{{ route('home') }}"><x-ui.logo class="logo-sm" /></a>

<main class="deck">

  <section class="slide dark active" aria-label="স্লাইড ১">
    <div class="brand"><x-ui.logo :dark="true" class="logo" /></div>
    <h1>আপনার অনলাইন স্টোর,<br><span class="accent">চালু করে দিই আমরা</span></h1>
    <p class="lead muted">ডোমেইন, হোস্টিং, ডিজাইন, সেটআপ আর মাসিক সাপোর্ট। আপনি শুধু প্রোডাক্ট আপলোড করবেন আর অর্ডার সামলাবেন।</p>
    <div class="pill-row">
      <span class="pill">বাংলা ও ইংরেজি</span>
      <span class="pill">মোবাইল-ফ্রেন্ডলি</span>
      <span class="pill">বিকাশ · নগদ · রকেট · COD</span>
      <span class="pill">ভুয়া অর্ডার সুরক্ষা</span>
      <span class="pill">Steadfast ও Pathao কুরিয়ার</span>
    </div>
  </section>

  <section class="slide">
    <span class="eyebrow">কেন নিজের ওয়েবসাইট</span>
    <h2>শুধু ফেসবুক পেজে বিক্রি করলে যা হয়</h2>
    <div class="grid c2">
      <div class="card"><span class="icon">💬</span><h3>প্রতিটা অর্ডার ইনবক্সে</h3><p>দাম, সাইজ, ঠিকানা একেকজনকে আলাদা করে বলতে হয়। সময় যায়, অর্ডার হারায়।</p></div>
      <div class="card"><span class="icon">📦</span><h3>স্টকের হিসাব মাথায়</h3><p>কোনটা আছে, কোনটা শেষ, খাতা বা মেমোরির উপর ভরসা।</p></div>
      <div class="card"><span class="icon">🚫</span><h3>ভুয়া অর্ডার</h3><p>ভুল নম্বর, মজা করে দেওয়া অর্ডারে ডেলিভারি খরচ নষ্ট।</p></div>
      <div class="card"><span class="icon">🏷️</span><h3>ব্র্যান্ড দেখায় না</h3><p>নিজের ডোমেইন আর ওয়েবসাইট কাস্টমারের আস্থা বাড়ায়।</p></div>
    </div>
  </section>

  <section class="slide dark">
    <span class="eyebrow">এক নজরে</span>
    <h2>আপনি যা পাবেন</h2>
    <div class="grid c4">
      <div class="card"><span class="icon">🛍️</span><h3>সুন্দর দোকান</h3><p>হোম, শপ, প্রোডাক্ট, কার্ট, চেকআউট, কাস্টমার অ্যাকাউন্ট।</p></div>
      <div class="card"><span class="icon">📊</span><h3>অ্যাডমিন প্যানেল</h3><p>প্রোডাক্ট, অর্ডার, স্টক, কাস্টমার, বিক্রির রিপোর্ট।</p></div>
      <div class="card"><span class="icon">🚚</span><h3>কুরিয়ার ও সুরক্ষা</h3><p>এক ক্লিকে Steadfast ও Pathao বুকিং, ভুয়া অর্ডার আর ঝুঁকিপূর্ণ কাস্টমার চেনা।</p></div>
      <div class="card"><span class="icon">🤝</span><h3>সাপোর্ট</h3><p>হোস্টিং, আপডেট, ব্যাকআপ, সমস্যায় সাহায্য।</p></div>
    </div>
  </section>

  <section class="slide">
    <div class="split">
      <div>
        <span class="eyebrow">দোকানের সামনের অংশ</span>
        <h2>প্রথম দেখাতেই পেশাদার</h2>
        <ul class="ticks">
          <li>বড় ব্যানার স্লাইডার, আপনার অফার দিয়ে</li>
          <li>ক্যাটাগরি আর সাব-ক্যাটাগরি</li>
          <li>বেস্ট সেলিং, ফিচার্ড, নতুন প্রোডাক্টের সারি</li>
          <li>সার্চ আর ক্যাটাগরি ফিল্টার</li>
        </ul>
      </div>
      <img class="shot" src="/images/presentations/ecommerce/home-banner.jpg" alt="অনলাইন স্টোরের হোমপেজ" loading="lazy">
    </div>
  </section>

  <section class="slide">
    <div class="split">
      <div>
        <span class="eyebrow">প্রোডাক্ট</span>
        <h2>বিক্রি বাড়ানোর মতো করে সাজানো</h2>
        <ul class="ticks">
          <li>আগের দাম কেটে ছাড়ের দাম, ছাড়ের % ব্যাজ</li>
          <li>"ফ্রি ডেলিভারি" ব্যাজ</li>
          <li>কার্টে যোগ বা এক ক্লিকে "অর্ডার করুন"</li>
          <li>সাইজ ও রং বাছাই, স্টক অনুযায়ী</li>
        </ul>
      </div>
      <img class="shot" src="/images/presentations/ecommerce/home-products.jpg" alt="হোমপেজে প্রোডাক্টের সারি" loading="lazy">
    </div>
  </section>

  <section class="slide">
    <div class="split">
      <div>
        <span class="eyebrow">প্রোডাক্ট পেজ</span>
        <h2>সব তথ্য এক জায়গায়</h2>
        <ul class="ticks">
          <li>একাধিক ছবির গ্যালারি</li>
          <li>বিস্তারিত বিবরণ, ডেলিভারি তথ্য</li>
          <li>WhatsApp আর "কল করুন" বাটন</li>
          <li>"আরও পছন্দ হতে পারে" দিয়ে বাড়তি বিক্রি</li>
        </ul>
      </div>
      <img class="shot" src="/images/presentations/ecommerce/product.jpg" alt="প্রোডাক্টের বিস্তারিত পেজ" loading="lazy">
    </div>
  </section>

  <section class="slide">
    <div class="split phone">
      <div>
        <span class="eyebrow">মোবাইল ও বাংলা</span>
        <h2>বেশিরভাগ কাস্টমার মোবাইলে কেনে</h2>
        <ul class="ticks">
          <li>মোবাইলের জন্য সাজানো লেআউট</li>
          <li>নিচে সব সময় মেনু: হোম, শপ, কার্ট, অর্ডার</li>
          <li>হালকা, দ্রুত লোড হওয়া পেজ</li>
          <li>এক ক্লিকে পুরো সাইট বাংলা বা ইংরেজি</li>
          <li>প্রোডাক্টের নাম ও বিবরণ বাংলায় লেখা যায়</li>
        </ul>
      </div>
      <div class="phone-frame"><img src="/images/presentations/ecommerce/mobile-product.jpg" alt="মোবাইলে প্রোডাক্ট পেজ" loading="lazy"></div>
    </div>
  </section>

  <section class="slide">
    <div class="split">
      <div>
        <span class="eyebrow">চেকআউট ও পেমেন্ট</span>
        <h2>অ্যাকাউন্ট ছাড়াই অর্ডার</h2>
        <ul class="ticks">
          <li>নাম, ফোন, ঠিকানা দিলেই অর্ডার</li>
          <li>ঢাকার ভিতরে ও বাইরে আলাদা ডেলিভারি চার্জ, নিজে থেকে হিসাব</li>
          <li>ক্যাশ অন ডেলিভারি, বিকাশ, নগদ, রকেট</li>
          <li>মোবাইল ওয়ালেটে ট্রানজ্যাকশন আইডি নিয়ে আপনি মিলিয়ে নেন</li>
        </ul>
      </div>
      <img class="shot" src="/images/presentations/ecommerce/checkout-bn.jpg" alt="বাংলায় চেকআউট পেজ" loading="lazy">
    </div>
  </section>

  <section class="slide dark">
    <span class="eyebrow">ভুয়া অর্ডার সুরক্ষা</span>
    <h2>ডেলিভারি খরচ আর স্টক, দুটোই বাঁচে</h2>
    <div class="grid c3">
      <div class="card"><span class="icon">🧮</span><h3>অঙ্কের প্রশ্ন</h3><p>অর্ডারের আগে সহজ একটা যোগ। বট বা স্প্যাম অর্ডার আটকে যায়।</p></div>
      <div class="card"><span class="icon">📱</span><h3>ফোন নম্বর লিমিট</h3><p>এক নম্বর থেকে ঘণ্টায় সর্বোচ্চ ৩টা অর্ডার। ভুল নম্বর যাচাই হয়।</p></div>
      <div class="card"><span class="icon">🔁</span><h3>ডুপ্লিকেট আটকানো</h3><p>একই নম্বর থেকে একই প্রোডাক্টের অর্ডার আগে থেকে থাকলে নতুনটা আটকে যায়।</p></div>
      <div class="card"><span class="icon">📦</span><h3>কনফার্মের পর স্টক কমে</h3><p>আপনি অর্ডার কনফার্ম করলে তবেই স্টক কমে। ভুয়া অর্ডারে স্টক আটকে থাকে না।</p></div>
      <div class="card"><span class="icon">💳</span><h3>পেমেন্ট যাচাই</h3><p>বিকাশ, নগদ, রকেটের পেমেন্ট আপনি মিলিয়ে "paid" না করা পর্যন্ত আনপেইড থাকে।</p></div>
      <div class="card"><span class="icon">🔎</span><h3>কাস্টমারের রেকর্ড</h3><p>এই নম্বরে আগে কয়টা ডেলিভারি, কয়টা বাতিল, সফলতার হার। "উচ্চ ঝুঁকি" হলে আগেই ফোন করে নিন।</p></div>
    </div>
  </section>

  <section class="slide">
    <span class="eyebrow">কুরিয়ার: Steadfast ও Pathao</span>
    <h2>পার্সেল বুকিং থেকে ডেলিভারি, নিজে থেকে</h2>
    <div class="grid c3">
      <div class="card"><span class="icon">🖱️</span><h3>এক ক্লিকে বুকিং</h3><p>নাম, ফোন, ঠিকানা আর COD-এর টাকা নিজে থেকে Steadfast বা Pathao-তে চলে যায়। আলাদা করে টাইপ নেই।</p></div>
      <div class="card"><span class="icon">📍</span><h3>Pathao-তে এলাকা বাছাই</h3><p>শহর, জোন আর এরিয়া তালিকা থেকে বাছুন। একই কাস্টমারের পরের অর্ডারে আগের এলাকা নিজে থেকেই বাছাই থাকে।</p></div>
      <div class="card"><span class="icon">📚</span><h3>একসাথে অনেক অর্ডার</h3><p>অর্ডারের তালিকা থেকে বেছে নিয়ে সবগুলো একবারে Steadfast-এ বুক।</p></div>
      <div class="card"><span class="icon">🔄</span><h3>অবস্থা নিজে থেকে আপডেট</h3><p>কুরিয়ার থেকে সঙ্গে সঙ্গে খবর আসে। বুক হলে "shipped", ডেলিভারি হলে "delivered", ফেরত এলে "cancelled"।</p></div>
      <div class="card"><span class="icon">🧭</span><h3>কাস্টমার ট্র্যাকিং</h3><p>কাস্টমার নিজের অ্যাকাউন্টে ট্র্যাকিং কোড আর পার্সেলের অবস্থা দেখে। ফোনে জিজ্ঞেস কম।</p></div>
      <div class="card"><span class="icon">🌐</span><h3>সব কুরিয়ারের রেকর্ড</h3><p>চাইলে Steadfast, Pathao, RedX মিলিয়ে কাস্টমারের আগের পার্সেলের হিসাব এক ক্লিকে।</p></div>
    </div>
  </section>

  <section class="slide">
    <span class="eyebrow">অ্যাডমিন প্যানেল</span>
    <h2>দোকান চালানো সহজ</h2>
    <div class="grid c3">
      <div class="card"><span class="icon">📈</span><h3>ড্যাশবোর্ড</h3><p>আজকের ও মোট বিক্রি, আয়, লাভ, অপেক্ষায় থাকা অর্ডার, কম স্টকের সতর্কতা।</p></div>
      <div class="card"><span class="icon">🏷️</span><h3>প্রোডাক্ট ও ক্যাটাগরি</h3><p>ছবি, দাম, স্টক, সাইজ ও রং, ফ্রি ডেলিভারি। ক্যাটাগরির ভিতরে সাব-ক্যাটাগরি।</p></div>
      <div class="card"><span class="icon">🧾</span><h3>অর্ডার</h3><p>স্ট্যাটাস বদলানো, অর্ডার এডিট, ইনভয়েস প্রিন্ট।</p></div>
      <div class="card"><span class="icon">☎️</span><h3>নতুন বিক্রি</h3><p>ফোনে বা দোকানে আসা অর্ডার প্যানেল থেকে নিজেই তুলুন।</p></div>
      <div class="card"><span class="icon">🗓️</span><h3>সেলস রিপোর্ট</h3><p>আজ, গতকাল, গত ৭ দিন, এই মাস, গত মাস বা নিজের বেছে নেওয়া তারিখ। প্রিন্ট করা যায়।</p></div>
      <div class="card"><span class="icon">👥</span><h3>কাস্টমার ও মেসেজ</h3><p>কাস্টমার তালিকা, কন্টাক্ট ফর্মের মেসেজ।</p></div>
    </div>
  </section>

  <section class="slide">
    <div class="grid c2" style="gap: 3vw;">
      <div>
        <span class="eyebrow">মার্কেটিং ও গুগল</span>
        <h2>বিজ্ঞাপনের ফল মাপুন</h2>
        <ul class="ticks">
          <li>Facebook Pixel: বিজ্ঞাপনের ফল আর রিটার্গেটিং</li>
          <li>Google Analytics ও Tag Manager</li>
          <li>SEO: প্রতিটা পেজের meta তথ্য, sitemap</li>
          <li>শেয়ার করলে সুন্দর ছবি আর শিরোনাম</li>
        </ul>
      </div>
      <div>
        <span class="eyebrow">ডিজাইন</span>
        <h2>আপনার ব্যবসার মতো</h2>
        <ul class="ticks">
          <li>গ্রোসারি, গ্যাজেট, ফ্যাশনের জন্য তৈরি টেমপ্লেট</li>
          <li>আপনার লোগো আর ব্র্যান্ডের রং</li>
          <li>হোম থেকে লগইন, সব পেজ একই ডিজাইনে</li>
          <li>ডিজাইন আমরা দেখি, আপনি দোকান চালান</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="slide dark">
    <span class="eyebrow">আমরা যা করে দিই</span>
    <h2>সেটআপ থেকে সাপোর্ট, সব আমাদের</h2>
    <div class="grid c2">
      <div class="card">
        <h3 class="accent">সেটআপ (একবার)</h3>
        <ul class="ticks" style="margin-top: .8rem;">
          <li>ডোমেইন আর SSL (https)</li>
          <li>হোস্টিং, স্টোর চালু</li>
          <li>টেমপ্লেট, লোগো, রং, ব্যানার</li>
          <li>ক্যাটাগরি, পেমেন্ট নম্বর, ডেলিভারি চার্জ</li>
          <li>Steadfast ও Pathao কুরিয়ার সংযোগ</li>
          <li>প্যানেল চালানোর ট্রেনিং</li>
        </ul>
      </div>
      <div class="card">
        <h3 class="accent">মাসিক সাপোর্ট</h3>
        <ul class="ticks" style="margin-top: .8rem;">
          <li>হোস্টিং আর নিয়মিত আপডেট</li>
          <li>ব্যাকআপ</li>
          <li>সমস্যা হলে ঠিক করা</li>
          <li>ছোট লেখা বা ব্যানার বদল</li>
          <li>অর্ডার বা প্যানেল নিয়ে প্রশ্নে সাহায্য</li>
        </ul>
      </div>
    </div>
    <p class="muted" style="margin-top: 1.2rem;">নতুন পেজ বা নতুন ফিচার আলাদা চুক্তিতে।</p>
  </section>

  <section class="slide">
    <span class="eyebrow">কীভাবে শুরু</span>
    <h2>পাঁচ ধাপে আপনার স্টোর লাইভ</h2>
    <div class="steps">
      <div class="card"><h3>ধরন ঠিক করা</h3><p class="muted">ব্যবসার ধরন আর পছন্দের ডিজাইন।</p></div>
      <div class="card"><h3>তথ্য দেওয়া</h3><p class="muted">লোগো, দোকানের তথ্য, পেমেন্ট নম্বর।</p></div>
      <div class="card"><h3>সেটআপ</h3><p class="muted">আমরা স্টোর সাজিয়ে আপনাকে দেখাই।</p></div>
      <div class="card"><h3>প্রোডাক্ট ও ট্রেনিং</h3><p class="muted">আপনি প্রোডাক্ট তোলেন, আমরা শেখাই।</p></div>
      <div class="card"><h3>লাইভ</h3><p class="muted">স্টোর চালু, অর্ডার নেওয়া শুরু।</p></div>
    </div>
  </section>

  <section class="slide dark">
    <div class="brand"><x-ui.logo :dark="true" class="logo" /></div>
    <h1>ধন্যবাদ</h1>
    <p class="lead muted">লাইভ উদাহরণ দেখুন: <a class="accent" href="https://shohojkenakata.com" target="_blank" rel="noopener">shohojkenakata.com</a></p>
    <div class="cta-row">
      <a class="cta" href="{{ route('contact.show', ['intent' => 'demo', 'service' => 'ecommerce-platform']) }}">ফ্রি ডেমো বুক করুন</a>
      <a class="cta ghost" href="{{ route('products.show', 'ecommerce-platform') }}">প্রোডাক্টের বিস্তারিত</a>
    </div>
  </section>

</main>

<div class="progress" id="progress"></div>
<div class="controls">
  <button type="button" id="prev" aria-label="আগের স্লাইড">‹</button>
  <span id="counter" aria-live="polite"></span>
  <button type="button" id="next" aria-label="পরের স্লাইড">›</button>
</div>

<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
(function () {
  var slides = document.querySelectorAll('.slide');
  var current = 0;
  var counter = document.getElementById('counter');
  var progress = document.getElementById('progress');

  function show(index) {
    current = Math.max(0, Math.min(slides.length - 1, index));
    slides.forEach(function (slide, i) { slide.classList.toggle('active', i === current); });
    counter.textContent = (current + 1) + ' / ' + slides.length;
    progress.style.width = ((current + 1) / slides.length * 100) + '%';
    history.replaceState(null, '', '#' + (current + 1));
  }

  document.getElementById('prev').addEventListener('click', function () { show(current - 1); });
  document.getElementById('next').addEventListener('click', function () { show(current + 1); });

  document.addEventListener('keydown', function (e) {
    if (e.target.closest('a, button') && [' ', 'Enter'].includes(e.key)) return;
    if (['ArrowRight', 'PageDown', ' ', 'Enter'].includes(e.key)) { e.preventDefault(); show(current + 1); }
    if (['ArrowLeft', 'PageUp', 'Backspace'].includes(e.key)) { e.preventDefault(); show(current - 1); }
    if (e.key === 'Home') show(0);
    if (e.key === 'End') show(slides.length - 1);
    if (e.key === 'f') document.documentElement.requestFullscreen?.();
  });

  var touchX = null;
  document.addEventListener('touchstart', function (e) { touchX = e.touches[0].clientX; });
  document.addEventListener('touchend', function (e) {
    if (touchX === null) return;
    var dx = e.changedTouches[0].clientX - touchX;
    if (Math.abs(dx) > 50) show(current + (dx < 0 ? 1 : -1));
    touchX = null;
  });

  show(parseInt(location.hash.slice(1), 10) - 1 || 0);
})();
</script>
</body>
</html>
