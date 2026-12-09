@extends('front.layouts.app')

@section('content')
<style>
/* Homepage Layout & Reference Theme */
.hyst-home .w {
    max-width: 1200px;
    margin: 0 auto;
    padding-left: max(16px, env(safe-area-inset-left, 0px));
    padding-right: max(16px, env(safe-area-inset-right, 0px));
}
.hyst-home h1, .hyst-home h2, .hyst-home h3, .hyst-home p { margin: 0; }
.hyst-home h2 {
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1.2;
    text-wrap: balance;
    color: var(--ink);
}
.hyst-home .sub {
    color: var(--ink2);
    font-size: 14px;
    font-weight: 500;
    margin-top: 4px;
}
.hyst-home .eyebrow {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--brand);
    display: inline-block;
}
.hyst-home .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1px solid transparent;
    border-radius: 12px;
    padding: 13px 22px;
    font: 700 14px var(--font);
    cursor: pointer;
    transition: transform .15s, background .15s, box-shadow .15s, border-color .15s;
    white-space: nowrap;
    text-decoration: none;
}
.hyst-home .btn:hover { transform: translateY(-1px); }
.hyst-home .btn:focus-visible,
.hyst-home .cat:focus-visible,
.hyst-home a:focus-visible,
.hyst-home input:focus-visible {
    outline: 3px solid var(--brand);
    outline-offset: 2px;
}
.hyst-home .btn-p { background: var(--brand); color: #fff; }
.hyst-home .btn-p:hover { background: var(--brand-d); }
.hyst-home .btn-o { background: var(--white); border-color: var(--line); color: var(--ink); }
.hyst-home .btn-o:hover { border-color: var(--brand); color: var(--brand); }
.hyst-home .btn-s { padding: 9px 16px; font-size: 13px; border-radius: 10px; }
.hyst-home svg.i {
    width: 1em;
    height: 1em;
    stroke: currentColor;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex: none;
}

/* Hero */
.hyst-home .hero { background: var(--hero); }
.hyst-home .hero .w {
    display: grid;
    grid-template-columns: 1fr 1.05fr;
    gap: 56px;
    align-items: center;
    padding-top: 48px;
    padding-bottom: 56px;
}
.hyst-home .hero h1 {
    font-size: 54px;
    font-weight: 800;
    line-height: 1.07;
    letter-spacing: -.04em;
    text-wrap: balance;
    color: var(--ink);
}
.hyst-home .hero p.lead {
    font-size: 17px;
    color: var(--ink2);
    font-weight: 500;
    margin: 18px 0 22px;
    max-width: 520px;
}
.hyst-home .srch-wrap { position: relative; }
.hyst-home .srch { display: flex; gap: 10px; flex-wrap: wrap; }
.hyst-home .srch label {
    flex: 1 1 240px;
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 0 16px;
    color: var(--brand);
    min-height: 52px;
    margin: 0;
}
.hyst-home .srch input {
    border: 0;
    outline: 0;
    font: 500 14px var(--font);
    color: var(--ink);
    width: 100%;
    background: none;
    padding: 0;
}
.hyst-home .srch input::placeholder { color: var(--mute); }

/* Search Suggestions Dropdown */
.hyst-home .srch-suggest {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    right: 0;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 16px 36px rgba(26, 20, 17, .14);
    z-index: 50;
    max-height: 340px;
    overflow-y: auto;
    display: none;
}
.hyst-home .srch-suggest.open { display: block; }
.hyst-home .srch-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    text-decoration: none;
    color: var(--ink);
    border-bottom: 1px solid var(--line);
    cursor: pointer;
    transition: background .12s;
}
.hyst-home .srch-item:last-child { border-bottom: none; }
.hyst-home .srch-item:hover { background: var(--bg); }
.hyst-home .srch-item img {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    object-fit: cover;
    flex: none;
}
.hyst-home .srch-item-meta { min-width: 0; flex: 1; }
.hyst-home .srch-item-title {
    font-size: 13.5px;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.hyst-home .srch-item-sub {
    font-size: 12px;
    color: var(--mute);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.hyst-home .pop {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    margin-top: 16px;
    font-size: 13px;
    color: var(--ink2);
}
.hyst-home .pop b { color: var(--ink); }
.hyst-home .pop a { color: var(--ink2); text-decoration: none; cursor: pointer; }
.hyst-home .pop a:hover { color: var(--brand); }
.hyst-home .hv { position: relative; }
.hyst-home .hv img.main {
    width: 100%;
    aspect-ratio: 584/340;
    object-fit: cover;
    border-radius: 24px;
    box-shadow: 0 18px 44px rgba(26, 20, 17, .2);
}
.hyst-home .badge {
    position: absolute;
    display: flex;
    align-items: center;
    gap: 7px;
    background: var(--white);
    border-radius: 10px;
    padding: 9px 14px;
    font-size: 12px;
    font-weight: 700;
    color: var(--ink);
    box-shadow: 0 8px 24px rgba(26, 20, 17, .16);
}
.hyst-home .badge svg { color: var(--green); }
.hyst-home .badge.a { right: -12px; bottom: 68px; }
.hyst-home .badge.b { right: 24px; bottom: 16px; }
.hyst-home .badge.b svg { color: var(--brand); }

/* Sections */
.hyst-home section { padding-top: 36px; }
.hyst-home .sh {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 20px;
}
.hyst-home .arrows { display: flex; gap: 8px; }
.hyst-home .arrows button {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1px solid var(--line);
    background: var(--white);
    color: var(--ink);
    cursor: pointer;
    display: grid;
    place-items: center;
    font-size: 16px;
}
.hyst-home .arrows button:hover { border-color: var(--brand); color: var(--brand); }

/* Categories */
.hyst-home .cats {
    display: grid;
    grid-auto-flow: column;
    grid-auto-columns: calc((100% - 108px) / 10);
    gap: 12px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    padding-bottom: 4px;
    scrollbar-width: none;
}
.hyst-home .cats::-webkit-scrollbar { display: none; }
.hyst-home .cat {
    display: block;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 14px;
    overflow: hidden;
    text-align: center;
    font-weight: 700;
    font-size: 12.5px;
    color: var(--ink);
    box-shadow: 0 2px 8px rgba(26, 20, 17, .06);
    transition: transform .2s, box-shadow .2s, border-color .2s;
    cursor: pointer;
    scroll-snap-align: start;
    text-decoration: none;
}
.hyst-home .cat:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(26, 20, 17, .12);
}
.hyst-home .cat.active {
    border-color: var(--brand);
    box-shadow: 0 0 0 2px var(--brand-t), 0 8px 20px rgba(217, 88, 43, .16);
    color: var(--brand);
}
.hyst-home .cat img { width: 100%; aspect-ratio: 1.18; object-fit: cover; }
.hyst-home .cat span {
    display: block;
    padding: 10px 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Active Filter Bar */
.hyst-home .filter-bar {
    display: none;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 10px 16px;
    margin-bottom: 18px;
    font-size: 13px;
    font-weight: 600;
    color: var(--ink2);
}
.hyst-home .filter-bar.active { display: flex; }
.hyst-home .filter-clear {
    background: var(--brand-t);
    color: var(--brand);
    border: none;
    border-radius: 8px;
    padding: 6px 12px;
    font: 700 12px var(--font);
    cursor: pointer;
}
.hyst-home .filter-clear:hover { background: var(--brand); color: #fff; }

/* Restaurants Grid 3 */
.hyst-home .grid3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
.hyst-home .rc {
    min-width: 0;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(26, 20, 17, .07);
    transition: transform .2s, box-shadow .2s;
    display: flex;
    flex-direction: column;
    position: relative;
}
.hyst-home .rc:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 32px rgba(26, 20, 17, .13);
}
.hyst-home .cov { position: relative; display: block; }
.hyst-home .cov img { width: 100%; aspect-ratio: 384/150; object-fit: cover; }
.hyst-home .heart {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--white);
    border: 0;
    display: grid;
    place-items: center;
    cursor: pointer;
    color: var(--ink);
    z-index: 3;
    box-shadow: 0 2px 8px rgba(26, 20, 17, .14);
}
.hyst-home .heart[aria-pressed=true] { color: var(--brand); }
.hyst-home .heart[aria-pressed=true] svg { fill: var(--brand); }
.hyst-home .lgo {
    position: absolute;
    left: 16px;
    bottom: -24px;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--white);
    border: 3px solid var(--white);
    box-shadow: 0 2px 8px rgba(26, 20, 17, .15);
    display: grid;
    place-items: center;
    font-weight: 800;
    color: var(--brand);
    font-size: 18px;
}
.hyst-home .rb {
    padding: 14px 16px 16px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex: 1;
    text-decoration: none;
    color: inherit;
}
.hyst-home .st {
    align-self: flex-end;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--green-t);
    color: var(--green);
}
.hyst-home .st.closed {
    background: var(--brand-t);
    color: var(--brand-d);
}
.hyst-home .rb h3 {
    font-size: 17px;
    font-weight: 700;
    margin-top: -4px;
    color: var(--ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.hyst-home .rt {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 13px;
    font-weight: 700;
    color: var(--ink);
}
.hyst-home .rt svg { color: #F2B134; fill: #F2B134; stroke: #F2B134; }
.hyst-home .mt {
    font-size: 13px;
    color: var(--mute);
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.hyst-home .mt2 {
    font-size: 13px;
    color: var(--ink2);
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
}
.hyst-home .off {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--gold-t);
    color: var(--gold);
    font-size: 12px;
    font-weight: 700;
    padding: 6px 10px;
    border-radius: 8px;
    align-self: flex-start;
    margin-top: 2px;
}

/* Load More Restaurants Button */
.hyst-home .btn-load-more {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: var(--brand);
    color: var(--white);
    font-family: inherit;
    font-weight: 700;
    font-size: 15px;
    padding: 14px 32px;
    border-radius: 14px;
    border: none;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
    box-shadow: 0 4px 14px rgba(217, 88, 43, .25);
}
.hyst-home .btn-load-more:hover {
    background: var(--brand-d);
    transform: translateY(-1px);
}

/* Popular Near You Grid 4 */
.hyst-home .grid4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
.hyst-home .nc {
    min-width: 0;
    display: flex;
    gap: 12px;
    align-items: center;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 10px;
    box-shadow: 0 2px 8px rgba(26, 20, 17, .06);
    transition: transform .2s;
    text-decoration: none;
    color: inherit;
}
.hyst-home .nc:hover { transform: translateY(-3px); }
.hyst-home .nc img { width: 64px; height: 64px; border-radius: 10px; object-fit: cover; flex: none; }
.hyst-home .nc > div { min-width: 0; flex: 1; }
.hyst-home .nc .r1 { display: flex; justify-content: space-between; gap: 6px; font-size: 13px; font-weight: 700; }
.hyst-home .nc .r1 span:first-child { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.hyst-home .nc p { font-size: 12px; color: var(--ink2); font-weight: 500; }
.hyst-home .nc p.m { color: var(--mute); font-size: 11px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

/* The HYST Difference */
.hyst-home .diff {
    display: grid;
    grid-template-columns: 260px repeat(3, 1fr);
    gap: 24px;
    align-items: center;
}
.hyst-home .diff h2 { font-size: 30px; line-height: 1.2; margin-top: 6px; }
.hyst-home .fc {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(26, 20, 17, .06);
    transition: transform .25s;
}
.hyst-home .fc:hover { transform: translateY(-4px); }
.hyst-home .fc .ic {
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: var(--brand-t);
    color: var(--brand);
    font-size: 24px;
    margin-bottom: 12px;
}
.hyst-home .fc .ic.g { background: var(--gold-t); color: var(--gold); }
.hyst-home .fc h3 { font-size: 15px; font-weight: 700; margin-bottom: 6px; color: var(--ink); }
.hyst-home .fc p { font-size: 13px; color: var(--ink2); font-weight: 500; line-height: 1.5; }

/* Foodie Circle */
.hyst-home .circle { background: var(--sand); margin-top: 48px; padding: 56px 0; }
.hyst-home .circle .w {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 64px;
    align-items: center;
}
.hyst-home .cv { position: relative; max-width: 420px; margin: 0 auto; padding: 16px 40px; }
.hyst-home .cv img {
    width: 100%;
    aspect-ratio: 340/300;
    object-fit: cover;
    border-radius: 24px;
    box-shadow: 0 14px 36px rgba(26, 20, 17, .18);
}
.hyst-home .cv .badge.c { top: 24px; right: 0; }
.hyst-home .cv .badge.d { bottom: 0; left: 0; }
.hyst-home .cv .badge.c svg { color: var(--brand); fill: var(--brand); }
.hyst-home .circle h2 { font-size: 38px; letter-spacing: -.03em; margin: 10px 0 14px; }
.hyst-home .circle p { font-size: 16px; color: var(--ink2); font-weight: 500; max-width: 500px; margin-bottom: 22px; }

/* Special Offers */
.hyst-home .offers { display: flex; align-items: center; gap: 28px; }
.hyst-home .offers h2 { white-space: nowrap; }
.hyst-home .ob {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    background: linear-gradient(90deg, #E8714A, #F0A94A);
    color: #fff;
    border-radius: 14px;
    padding: 16px 24px;
    font-weight: 700;
    font-size: 17px;
    box-shadow: 0 8px 22px rgba(232, 113, 74, .3);
}
.hyst-home .ob span { display: flex; align-items: center; gap: 12px; }
.hyst-home .ob .btn { background: #fff; color: var(--ink); padding: 9px 16px; font-size: 13px; border-radius: 8px; }

/* Partner & App */
.hyst-home .pa { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; padding-bottom: 56px; }
.hyst-home .pc, .hyst-home .ap {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 18px;
    overflow: hidden;
    display: flex;
    align-items: stretch;
    box-shadow: 0 2px 10px rgba(26, 20, 17, .06);
}
.hyst-home .pc img { width: 42%; object-fit: cover; flex: none; }
.hyst-home .pc div, .hyst-home .ap .at {
    padding: 26px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    justify-content: center;
    min-width: 0;
}
.hyst-home .pc h3, .hyst-home .ap h3 {
    font-size: 22px;
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1.25;
    color: var(--ink);
}
.hyst-home .pc p { font-size: 13px; color: var(--ink2); font-weight: 500; }
.hyst-home .pc .cta { display: flex; gap: 10px; flex-wrap: wrap; padding: 0; }
.hyst-home .ap { background: var(--brand-t); gap: 20px; padding-left: 24px; }
.hyst-home .phones { position: relative; width: 170px; flex: none; min-height: 210px; }
.hyst-home .ph1 {
    position: absolute;
    left: 0;
    top: 20px;
    width: 100px;
    height: 190px;
    border-radius: 22px;
    background: var(--brand);
    display: grid;
    place-items: center;
}
.hyst-home .ph1 i {
    display: grid;
    place-items: center;
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: #fff;
    color: var(--brand);
    font-size: 28px;
}
.hyst-home .ph1 i svg { fill: var(--brand); }
.hyst-home .ph2 {
    position: absolute;
    left: 58px;
    top: 36px;
    width: 110px;
    height: 180px;
    border-radius: 22px;
    background: #fff;
    border: 3px solid var(--ink);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 9px;
    font-weight: 600;
    color: var(--ink2);
    text-align: center;
    padding: 6px;
}
.hyst-home .qr-box svg { width: 72px; height: 72px; display: block; }
.hyst-home .stores { display: flex; gap: 8px; flex-wrap: wrap; }
.hyst-home .store {
    background: var(--ink);
    color: #fff;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 8px;
    line-height: 1.1;
    text-decoration: none;
    display: inline-block;
}
.hyst-home .store b { display: block; font-size: 13px; }
.hyst-home .ap ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    gap: 5px;
    font-size: 12px;
    font-weight: 500;
    color: var(--ink2);
}
.hyst-home .ap li { display: flex; gap: 6px; align-items: center; }
.hyst-home .ap li svg { color: var(--green); }

/* Empty state */
.hyst-home .empty-box {
    grid-column: 1 / -1;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 48px 20px;
    text-align: center;
    color: var(--ink2);
}

/* Reveal animation */
@media(prefers-reduced-motion: no-preference) {
    .hyst-home .rc, .hyst-home .fc, .hyst-home .cat, .hyst-home .nc { animation: hystUp .45s both; }
    @keyframes hystUp { from { opacity: .001; transform: translateY(12px); } to { opacity: 1; transform: none; } }
}

/* Tablet */
@media(max-width: 1100px) {
    .hyst-home .cats { grid-auto-columns: calc((100% - 48px) / 5); }
    .hyst-home .grid3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .hyst-home .grid4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .hyst-home .diff { grid-template-columns: 1fr 1fr 1fr; }
    .hyst-home .diff > div:first-child { grid-column: 1 / -1; }
    .hyst-home .pa { grid-template-columns: 1fr; }
    .hyst-home .hero .w { gap: 32px; }
    .hyst-home .hero h1 { font-size: 44px; }
    .hyst-home .offers { flex-direction: column; align-items: stretch; gap: 14px; }
    .hyst-home .offers h2 { white-space: normal; }
}

/* Mobile */
@media(max-width: 760px) {
    .hyst-home .hero .w { grid-template-columns: 1fr; padding-top: 28px; padding-bottom: 36px; }
    .hyst-home .hero h1 { font-size: 36px; }
    .hyst-home .hv { order: -1; }
    .hyst-home .badge.a { right: 8px; bottom: 60px; }
    .hyst-home .badge.b { right: 8px; }
    .hyst-home .cats {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        gap: 10px;
        padding-bottom: 6px;
        margin-right: calc(-1 * max(16px, env(safe-area-inset-right, 0px)));
        -webkit-overflow-scrolling: touch;
    }
    .hyst-home .cat { flex: 0 0 96px; scroll-snap-align: start; }
    .hyst-home .arrows { display: none; }
    .hyst-home .grid3 { grid-template-columns: minmax(0, 1fr); }
    .hyst-home .grid4 { grid-template-columns: minmax(0, 1fr); }
    .hyst-home .diff { grid-template-columns: 1fr; }
    .hyst-home .circle .w { grid-template-columns: 1fr; gap: 28px; }
    .hyst-home .circle h2 { font-size: 30px; }
    .hyst-home .pc { flex-direction: column; }
    .hyst-home .pc img { width: 100%; height: 180px; }
    .hyst-home .ap { flex-direction: column; align-items: flex-start; }
    .hyst-home .ob { flex-direction: column; align-items: flex-start; }
    .hyst-home h2 { font-size: 23px; }
    .hyst-home .btn { min-height: 44px; }
    .hyst-home .srch .btn { flex: 1; }
}
</style>

<main class="hyst-home">
    {{-- HERO --}}
    <div class="hero">
        <div class="w">
            <div>
                <h1>Your Favourite Food. Your Local Restaurants. Your HYST.</h1>
                <p class="lead">Discover amazing local restaurants, explore delicious food and enjoy convenient delivery straight to your door.</p>

                <div class="srch-wrap">
                    <form class="srch" id="homeSearchForm">
                        <label>
                            <svg class="i" viewBox="0 0 24 24" style="width:18px;height:18px">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <input id="homeSearchInput" type="text" autocomplete="off" placeholder="Enter postcode, restaurant or cuisine" aria-label="Postcode, restaurant or cuisine">
                        </label>
                        <button type="submit" class="btn btn-p">
                            <svg class="i" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m21 21-4.3-4.3"/>
                            </svg>
                            Search
                        </button>
                        <a class="btn btn-o" href="#restaurants">Explore Restaurants</a>
                    </form>
                    <div id="homeSearchSuggestions" class="srch-suggest" role="listbox" aria-label="Search suggestions"></div>
                </div>

                <div class="pop">
                    <b>Popular:</b>
                    <a href="#restaurants" data-pop-search="Pizza">Pizza</a>
                    <a href="#restaurants" data-pop-search="Indian">Indian</a>
                    <a href="#restaurants" data-pop-search="Burgers">Burgers</a>
                    <a href="#restaurants" data-pop-search="Halal">Halal</a>
                </div>
            </div>

            <div class="hv">
                <img class="main" src="{{ asset('images/home/hero-food.jpg') }}" alt="Selection of biryani, burgers, pizza and tacos on a wooden table">
                <div class="badge a">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                    0% Commission · True Local Prices
                </div>
                <div class="badge b">
                    <svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    Fast Delivery via Uber Direct
                </div>
            </div>
        </div>
    </div>

    {{-- CUISINES / CATEGORIES --}}
    <section id="cuisines">
        <div class="w">
            <div class="sh">
                <h2>What are you craving today?</h2>
                <div class="arrows">
                    <button type="button" aria-label="Previous" id="cp">‹</button>
                    <button type="button" aria-label="Next" id="cn">›</button>
                </div>
            </div>

            <div class="cats" id="cats">
                @foreach($categories as $category)
                    @php
                        $imagePath = public_path($category->image);
                        $catImg = file_exists($imagePath)
                            ? asset($category->image)
                            : asset('restaurant/' . $category->image);
                    @endphp
                    <button type="button"
                            class="cat home-cat-btn"
                            data-cat-id="{{ $category->id }}"
                            data-cat-name="{{ strtolower($category->name) }}">
                        <img src="{{ $catImg }}" alt="{{ $category->name }}" loading="lazy">
                        <span>{{ $category->name }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- RESTAURANTS YOU'LL LOVE --}}
    <section id="restaurants">
        <div class="w">
            <div class="sh">
                <div>
                    <h2>Restaurants You'll Love</h2>
                    <p class="sub">Discover the best food from restaurants around you.</p>
                </div>
            </div>

            <div id="activeFilterBar" class="filter-bar">
                <span id="activeFilterText">Showing matching restaurants</span>
                <button type="button" id="clearFilterBtn" class="filter-clear">Clear filter</button>
            </div>

            <div class="grid3" id="homeRestaurantGrid">
                @forelse($restaurants as $rIdx => $restaurant)
                    @php
                        $avgRating = $restaurant->reviews ? ($restaurant->reviews->avg('rating') ?? 0) : 0;
                        $isFav = in_array($restaurant->id, $favoriteIds ?? []);
                        $restImg = $restaurant->image
                            ? asset('storage/' . $restaurant->image)
                            : asset('images/home/hero-food.jpg');
                        $dietaryList = is_array($restaurant->dietary_categories) ? $restaurant->dietary_categories : [];
                        $catIds = is_array($restaurant->category_ids) ? $restaurant->category_ids : [];
                        $metaParts = array_filter([
                            $restaurant->location,
                            ...array_map(fn($d) => ucfirst($d), $dietaryList),
                        ]);
                        $metaText = !empty($metaParts) ? implode(' · ', array_slice($metaParts, 0, 3)) : 'Local Kitchen';
                    @endphp
                    <article class="rc home-rest-card"
                             style="{{ $rIdx >= 9 ? 'display:none;' : '' }}"
                             data-id="{{ $restaurant->id }}"
                             data-slug="{{ $restaurant->slug }}"
                             data-name="{{ strtolower($restaurant->name) }}"
                             data-location="{{ strtolower($restaurant->location ?? '') }}"
                             data-postcode="{{ strtolower($restaurant->postcode ?? '') }}"
                             data-categories="{{ implode(',', $catIds) }}"
                             data-dietary="{{ strtolower(implode(',', $dietaryList)) }}"
                             data-initial-hidden="{{ $rIdx >= 9 ? '1' : '0' }}">
                        <div class="cov">
                            <a href="{{ $restaurant->is_open ? url('/restaurant/' . $restaurant->slug) : 'javascript:void(0)' }}"
                               style="{{ $restaurant->is_open ? '' : 'cursor:not-allowed;' }}">
                                <img src="{{ $restImg }}" alt="{{ $restaurant->name }}" loading="lazy">
                            </a>
                            <button type="button"
                                    class="heart home-fav-btn"
                                    data-restaurant-id="{{ $restaurant->id }}"
                                    aria-pressed="{{ $isFav ? 'true' : 'false' }}"
                                    aria-label="Favourite {{ $restaurant->name }}">
                                <svg class="i" viewBox="0 0 24 24" style="width:16px;height:16px">
                                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8Z"/>
                                </svg>
                            </button>
                            <div class="lgo">{{ strtoupper(substr($restaurant->name, 0, 1)) }}</div>
                        </div>

                        <a class="rb"
                           href="{{ $restaurant->is_open ? url('/restaurant/' . $restaurant->slug) : 'javascript:void(0)' }}"
                           style="{{ $restaurant->is_open ? '' : 'cursor:not-allowed;opacity:0.8;' }}">
                            <span class="st {{ $restaurant->is_open ? '' : 'closed' }}">
                                {{ $restaurant->is_open ? 'Open' : 'Closed' }}
                            </span>
                            <h3>{{ $restaurant->name }}</h3>
                            <div class="rt">
                                <svg class="i" viewBox="0 0 24 24">
                                    <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                                </svg>
                                {{ $avgRating > 0 ? number_format($avgRating, 1) : 'New' }}
                            </div>
                            <div class="mt">{{ $metaText }}</div>
                            <div class="mt2">
                                <svg class="i" viewBox="0 0 24 24" style="width:14px;height:14px">
                                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                </svg>
                                {{ $restaurant->today_hours_text ?: 'Fast delivery' }}
                            </div>
                            @if($restaurant->featuredOffer)
                                <span class="off">
                                    <svg class="i" viewBox="0 0 24 24" style="width:13px;height:13px">
                                        <path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8Z"/>
                                        <circle cx="7" cy="7" r="1"/>
                                    </svg>
                                    @if($restaurant->featuredOffer->value_type == 'percent')
                                        {{ $restaurant->featuredOffer->value }}% OFF — {{ Str::limit($restaurant->featuredOffer->title, 24) }}
                                    @else
                                        £{{ $restaurant->featuredOffer->value }} OFF — {{ Str::limit($restaurant->featuredOffer->title, 24) }}
                                    @endif
                                </span>
                            @endif
                        </a>
                    </article>
                @empty
                    <div class="empty-box">
                        <h3>No Restaurants Found</h3>
                        <p class="sub">Local restaurants will appear here soon.</p>
                    </div>
                @endforelse

                <div id="homeNoMatch" class="empty-box" style="display:none;">
                    <h3>No restaurants match your search</h3>
                    <p class="sub">Try a different postcode, restaurant name, or cuisine.</p>
                </div>
            </div>

            @php $totalRestCount = $restaurants->count(); @endphp
            <div id="homeLoadMoreContainer" style="{{ $totalRestCount > 9 ? '' : 'display:none;' }} text-align:center; margin-top:32px;">
                <button id="homeLoadMoreBtn" type="button" class="btn-load-more">
                    <span>View All Restaurants ({{ max(0, $totalRestCount - 9) }} more)</span>
                    <svg class="i" viewBox="0 0 24 24" style="width:18px;height:18px;transition:transform .2s ease"><path d="m6 9 6 6 6-6"/></svg>
                </button>
            </div>
        </div>
    </section>

    {{-- POPULAR NEAR YOU --}}
    <section id="homePopularSection">
        <div class="w">
            <div class="sh">
                <h2>Popular Near You</h2>
            </div>
            <div class="grid4" id="homePopularGrid">
                @foreach($restaurants as $pIdx => $popRest)
                    @php
                        $popRating = $popRest->reviews ? ($popRest->reviews->avg('rating') ?? 0) : 0;
                        $popImg = $popRest->image
                            ? asset('storage/' . $popRest->image)
                            : asset('images/home/hero-food.jpg');
                        $popMeta = !empty($popRest->dietary_categories)
                            ? implode(' · ', array_map('ucfirst', array_slice($popRest->dietary_categories, 0, 3)))
                            : ($popRest->location ?? 'Local Kitchen');
                    @endphp
                    <a class="nc home-pop-card" style="{{ $pIdx >= 4 ? 'display:none;' : '' }}" href="{{ url('/restaurant/' . $popRest->slug) }}">
                        <img src="{{ $popImg }}" alt="{{ $popRest->name }}" loading="lazy">
                        <div>
                            <div class="r1">
                                <span>{{ $popRest->name }}</span>
                                <span class="rt">
                                    <svg class="i" viewBox="0 0 24 24">
                                        <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                                    </svg>
                                    {{ $popRating > 0 ? number_format($popRating, 1) : 'New' }}
                                </span>
                            </div>
                            <p>{{ $popRest->is_open ? 'Open now' : 'Closed' }}</p>
                            <p class="m">{{ $popMeta }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div id="popLoadMoreContainer" style="{{ $totalRestCount > 4 ? '' : 'display:none;' }} text-align:center; margin-top:32px;">
                <button id="popLoadMoreBtn" type="button" class="btn-load-more">
                    <span>View All Restaurants ({{ max(0, $totalRestCount - 4) }} more)</span>
                    <svg class="i" viewBox="0 0 24 24" style="width:18px;height:18px;transition:transform .2s ease"><path d="m6 9 6 6 6-6"/></svg>
                </button>
            </div>
        </div>
    </section>

    {{-- THE HYST DIFFERENCE --}}
    <section>
        <div class="w diff">
            <div>
                <span class="eyebrow">The HYST Difference</span>
                <h2>Food Ordering Should Be Better.</h2>
            </div>
            <div class="fc">
                <div class="ic">
                    <svg class="i" viewBox="0 0 24 24"><path d="M3 9l1-5h16l1 5M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M5 12v8h14v-8"/></svg>
                </div>
                <h3>Supporting Local Restaurants</h3>
                <p>Discover independent restaurants and support local food businesses.</p>
            </div>
            <div class="fc">
                <div class="ic g">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8Z"/><circle cx="7" cy="7" r="1"/></svg>
                </div>
                <h3>Transparent Pricing</h3>
                <p>Enjoy clear and transparent pricing throughout the ordering journey.</p>
            </div>
            <div class="fc">
                <div class="ic">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8Z"/></svg>
                </div>
                <h3>Food You'll Love</h3>
                <p>Explore delicious meals and discover new local favourites.</p>
            </div>
        </div>
    </section>

    {{-- FOODIE CIRCLE --}}
    <div class="circle" id="circle">
        <div class="w">
            <div class="cv">
                <img src="{{ asset('images/home/foodie-circle.jpg') }}" alt="Friends enjoying a meal together" loading="lazy">
                <div class="badge c">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8Z"/></svg>
                    Share your finds
                </div>
                <div class="badge d">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                    Private circles
                </div>
            </div>
            <div>
                <span class="eyebrow">Foodie Circle</span>
                <h2>More Than Food. It's a Community.</h2>
                <p>Share honest dining thoughts, discover secret menu items, and connect with fellow foodies. Real recommendations from real people.</p>
                <a class="btn btn-p" href="{{ route('front.community.index') }}">Explore Foodie Circle →</a>
            </div>
        </div>
    </div>

    {{-- PARTNER & APP PROMOTION --}}
    <section id="partner">
        <div class="w pa">
            <div class="pc">
                <img src="{{ asset('images/home/partner-chef.jpg') }}" alt="Chef plating a dish in a restaurant kitchen" loading="lazy">
                <div>
                    <h3>Your Restaurant Deserves More.</h3>
                    <p>Join HYST and connect with more customers while growing your restaurant business.</p>
                    <div class="cta">
                        <button type="button" class="btn btn-p btn-s" onclick="openPartnerModal()">Become a HYST Partner</button>
                        <a class="btn btn-o btn-s" href="{{ route('front.become.partner.page') }}">Learn More</a>
                    </div>
                </div>
            </div>

            <div class="ap">
                <div class="phones">
                    <div class="ph1">
                        <i>
                            <svg class="i" viewBox="0 0 24 24">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                            </svg>
                        </i>
                    </div>
                    <div class="ph2">
                        <div class="qr-box">{!! $qrCode ?? '' !!}</div>
                        Scan to get the app
                    </div>
                </div>
                <div class="at">
                    <h3>Your Favourite Food, Just a Tap Away.</h3>
                    <div class="stores">
                        <a href="javascript:void(0)" onclick="if(typeof openIosInstallModal === 'function'){openIosInstallModal();}else{window.location.href='#restaurants';}" class="store">
                            Download on the<b>App Store</b>
                        </a>
                        <a href="{{ route('front.restaurants') }}" class="store">
                            GET IT ON<b>Google Play</b>
                        </a>
                    </div>
                    <ul>
                        <li>
                            <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                            Order faster on mobile
                        </li>
                        <li>
                            <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                            Live order tracking
                        </li>
                        <li>
                            <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                            Offers from local restaurants
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
(function() {
    // Category scroll arrows
    const catsEl = document.getElementById('cats');
    const prevBtn = document.getElementById('cp');
    const nextBtn = document.getElementById('cn');
    if (catsEl && prevBtn && nextBtn) {
        nextBtn.addEventListener('click', () => catsEl.scrollBy({ left: 300, behavior: 'smooth' }));
        prevBtn.addEventListener('click', () => catsEl.scrollBy({ left: -300, behavior: 'smooth' }));
    }

    // Functional Search & Category Filtering
    const searchForm = document.getElementById('homeSearchForm');
    const searchInput = document.getElementById('homeSearchInput');
    const suggestBox = document.getElementById('homeSearchSuggestions');
    const catBtns = document.querySelectorAll('.home-cat-btn');
    const popLinks = document.querySelectorAll('[data-pop-search]');
    const cards = Array.from(document.querySelectorAll('.home-rest-card'));
    const noMatch = document.getElementById('homeNoMatch');
    const filterBar = document.getElementById('activeFilterBar');
    const filterText = document.getElementById('activeFilterText');
    const clearFilterBtn = document.getElementById('clearFilterBtn');
    const homeLoadMoreContainer = document.getElementById('homeLoadMoreContainer');
    const homeLoadMoreBtn = document.getElementById('homeLoadMoreBtn');
    const popLoadMoreContainer = document.getElementById('popLoadMoreContainer');
    const popLoadMoreBtn = document.getElementById('popLoadMoreBtn');
    const popCards = Array.from(document.querySelectorAll('.home-pop-card'));

    let activeCatId = 'all';
    let activeCatName = '';
    let searchTerm = '';
    let showAll = false;

    const catList = Array.from(catBtns).map(b => ({
        id: b.dataset.catId,
        name: b.querySelector('span')?.textContent.trim() || '',
        lower: b.dataset.catName || ''
    }));

    const restList = cards.map(c => ({
        id: c.dataset.id,
        slug: c.dataset.slug,
        name: c.querySelector('h3')?.textContent.trim() || '',
        lowerName: c.dataset.name || '',
        location: c.dataset.location || '',
        postcode: c.dataset.postcode || '',
        dietary: c.dataset.dietary || '',
        categories: (c.dataset.categories || '').split(',').map(s => s.trim()).filter(Boolean),
        img: c.querySelector('.cov img')?.getAttribute('src') || '',
        status: c.querySelector('.st')?.textContent.trim() || 'Open'
    }));

    function applyHomeFilters() {
        let matched = 0;
        const hasFilter = (activeCatId !== 'all') || (searchTerm.length > 0);

        cards.forEach((card, idx) => {
            const name = card.dataset.name || '';
            const loc = card.dataset.location || '';
            const pc = card.dataset.postcode || '';
            const dietary = card.dataset.dietary || '';
            const cats = (card.dataset.categories || '').split(',').map(s => s.trim()).filter(Boolean);

            let ok = true;
            if (activeCatId !== 'all' && !cats.includes(activeCatId)) {
                ok = false;
            }
            if (searchTerm) {
                const matchingCatIds = catList
                    .filter(c => c.lower.includes(searchTerm))
                    .map(c => c.id);
                const matchesCat = cats.some(cid => matchingCatIds.includes(cid));
                const matchesText = name.includes(searchTerm) || loc.includes(searchTerm) || pc.includes(searchTerm) || dietary.includes(searchTerm);
                if (!matchesText && !matchesCat) {
                    ok = false;
                }
            }

            if (ok) {
                matched++;
                if (!hasFilter && !showAll && idx >= 9) {
                    card.style.display = 'none';
                } else {
                    card.style.display = '';
                }
            } else {
                card.style.display = 'none';
            }
        });

        if (noMatch) {
            noMatch.style.display = matched === 0 ? 'block' : 'none';
        }

        if (homeLoadMoreContainer) {
            if (!hasFilter && matched > 9) {
                homeLoadMoreContainer.style.display = 'block';
                const span = homeLoadMoreBtn?.querySelector('span');
                const icon = homeLoadMoreBtn?.querySelector('svg');
                if (span) {
                    span.textContent = showAll ? 'Show Less' : `View All Restaurants (${matched - 9} more)`;
                }
                if (icon) {
                    icon.style.transform = showAll ? 'rotate(180deg)' : '';
                }
            } else {
                homeLoadMoreContainer.style.display = 'none';
            }
        }

        if (filterBar && filterText) {
            if (hasFilter) {
                const parts = [];
                if (activeCatName) parts.push('Category: ' + activeCatName);
                if (searchTerm) parts.push('Search: "' + searchInput.value.trim() + '"');
                filterText.textContent = parts.join(' · ') + ' (' + matched + ' found)';
                filterBar.classList.add('active');
            } else {
                filterBar.classList.remove('active');
            }
        }
    }

    function renderSuggestions(q) {
        if (!suggestBox) return;
        const term = q.trim().toLowerCase();
        if (!term) {
            suggestBox.classList.remove('open');
            suggestBox.innerHTML = '';
            return;
        }

        const matchedCats = catList.filter(c => c.lower.includes(term)).slice(0, 3);
        const matchedRests = restList.filter(r =>
            r.lowerName.includes(term) ||
            r.location.includes(term) ||
            r.postcode.includes(term) ||
            r.dietary.includes(term)
        ).slice(0, 6);

        if (matchedCats.length === 0 && matchedRests.length === 0) {
            suggestBox.innerHTML = '<div class="srch-item"><div class="srch-item-meta"><div class="srch-item-title">No instant matches</div><div class="srch-item-sub">Press Search to filter all restaurants</div></div></div>';
            suggestBox.classList.add('open');
            return;
        }

        let html = '';
        matchedCats.forEach(c => {
            html += `<div class="srch-item" data-suggest-cat="${c.id}" data-suggest-catname="${c.name}">
                <div style="width:40px;height:40px;border-radius:8px;background:var(--brand-t);color:var(--brand);display:grid;place-items:center;font-weight:800;font-size:14px;">#</div>
                <div class="srch-item-meta">
                    <div class="srch-item-title">${c.name}</div>
                    <div class="srch-item-sub">Cuisine / Category</div>
                </div>
            </div>`;
        });
        matchedRests.forEach(r => {
            html += `<a class="srch-item" href="/restaurant/${r.slug}">
                <img src="${r.img}" alt="${r.name}">
                <div class="srch-item-meta">
                    <div class="srch-item-title">${r.name}</div>
                    <div class="srch-item-sub">${r.location || 'Local Kitchen'} · ${r.status}</div>
                </div>
            </a>`;
        });
        suggestBox.innerHTML = html;
        suggestBox.classList.add('open');

        suggestBox.querySelectorAll('[data-suggest-cat]').forEach(el => {
            el.addEventListener('click', () => {
                selectCategory(el.dataset.suggestCat, el.dataset.suggestCatname);
                suggestBox.classList.remove('open');
                document.getElementById('restaurants')?.scrollIntoView({ behavior: 'smooth' });
            });
        });
    }

    function selectCategory(catId, catName) {
        if (activeCatId === catId) {
            activeCatId = 'all';
            activeCatName = '';
            catBtns.forEach(b => b.classList.remove('active'));
        } else {
            activeCatId = catId;
            activeCatName = catName;
            catBtns.forEach(b => b.classList.toggle('active', b.dataset.catId === catId));
        }
        applyHomeFilters();
    }

    catBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const name = btn.querySelector('span')?.textContent.trim() || '';
            selectCategory(btn.dataset.catId, name);
            document.getElementById('restaurants')?.scrollIntoView({ behavior: 'smooth' });
        });
    });

    popLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const q = link.dataset.popSearch || '';
            if (searchInput) searchInput.value = q;
            searchTerm = q.toLowerCase();
            activeCatId = 'all';
            activeCatName = '';
            catBtns.forEach(b => b.classList.remove('active'));
            applyHomeFilters();
            document.getElementById('restaurants')?.scrollIntoView({ behavior: 'smooth' });
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            searchTerm = searchInput.value.trim().toLowerCase();
            renderSuggestions(searchInput.value);
            applyHomeFilters();
        });
        searchInput.addEventListener('focus', () => {
            if (searchInput.value.trim()) renderSuggestions(searchInput.value);
        });
    }

    if (searchForm) {
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (suggestBox) suggestBox.classList.remove('open');
            searchTerm = (searchInput?.value || '').trim().toLowerCase();
            applyHomeFilters();
            document.getElementById('restaurants')?.scrollIntoView({ behavior: 'smooth' });
        });
    }

    document.addEventListener('click', (e) => {
        if (suggestBox && !e.target.closest('.srch-wrap')) {
            suggestBox.classList.remove('open');
        }
    });

    if (clearFilterBtn) {
        clearFilterBtn.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            searchTerm = '';
            activeCatId = 'all';
            activeCatName = '';
            catBtns.forEach(b => b.classList.remove('active'));
            applyHomeFilters();
        });
    }

    if (homeLoadMoreBtn) {
        homeLoadMoreBtn.addEventListener('click', () => {
            showAll = !showAll;
            applyHomeFilters();
            if (!showAll) {
                document.getElementById('restaurants')?.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    let popShowAll = false;
    if (popLoadMoreBtn) {
        popLoadMoreBtn.addEventListener('click', () => {
            popShowAll = !popShowAll;
            popCards.forEach((c, idx) => {
                c.style.display = (!popShowAll && idx >= 4) ? 'none' : '';
            });
            const span = popLoadMoreBtn.querySelector('span');
            const icon = popLoadMoreBtn.querySelector('svg');
            if (span) {
                span.textContent = popShowAll ? 'Show Less' : `View All Restaurants (${Math.max(0, popCards.length - 4)} more)`;
            }
            if (icon) {
                icon.style.transform = popShowAll ? 'rotate(180deg)' : '';
            }
            if (!popShowAll) {
                document.getElementById('homePopularSection')?.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // Favourite heart toggle wired to /restaurant/{id}/favorite
    document.querySelectorAll('.home-fav-btn').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            e.stopPropagation();
            const restId = btn.dataset.restaurantId;
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch(`/restaurant/${restId}/favorite`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });
                if (res.status === 401) {
                    window.location.href = '/login';
                    return;
                }
                if (res.ok) {
                    const isPressed = btn.getAttribute('aria-pressed') === 'true';
                    btn.setAttribute('aria-pressed', isPressed ? 'false' : 'true');
                }
            } catch (err) {
                console.error('Favorite toggle error:', err);
            }
        });
    });
})();
</script>
@endsection
