// Лаб 7 — 50 хэрэглэгчээр MySQL ба Redis хурдыг харьцуулах
// Ажиллуулах: node bench/bench.js [users] [requestsPerUser]
// Сонголт: PASS=... SEARCH=... ONLY=search
const BASE = "http://localhost/lab/lab07";
const USERS = Number(process.argv[2] || 50);
const PER_USER = Number(process.argv[3] || 20);
const SEARCH = process.env.SEARCH || "Fluffy";
const ONLY = process.env.ONLY || "";
const PASS = process.env.PASS || "admin123";

async function login() {
    const res = await fetch(BASE + "/goodlogin.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "email=admin%40test.mn&pass=" + encodeURIComponent(PASS),
        redirect: "manual",
    });
    const cookie = (res.headers.get("set-cookie") || "").split(";")[0];
    if (res.status !== 302 || !cookie) throw new Error("Нэвтэрч чадсангүй");
    return cookie;
}

async function user(cookie, url, times) {
    const out = [];
    for (let i = 0; i < times; i++) {
        const t = performance.now();
        const res = await fetch(url, { headers: { Cookie: cookie } });
        const html = await res.text();
        const ms = performance.now() - t;
        const src = html.includes("<b>REDIS</b>") ? "REDIS" : html.includes("<b>MYSQL</b>") ? "MYSQL" : "?";
        out.push({ ms, ok: res.status === 200, src });
    }
    return out;
}

async function run(name, url, cookies) {
    const t = performance.now();
    const all = (await Promise.all(cookies.map(c => user(c, url, PER_USER)))).flat();
    const total = (performance.now() - t) / 1000;
    const ms = all.map(r => r.ms).sort((a, b) => a - b);
    const pick = p => ms[Math.min(ms.length - 1, Math.floor(ms.length * p))];
    const count = s => all.filter(r => r.src === s).length;
    return {
        "Тест": name,
        "Хүсэлт": all.length,
        "Алдаа": all.filter(r => !r.ok).length,
        "Дундаж ms": +(ms.reduce((a, b) => a + b, 0) / ms.length).toFixed(1),
        "Медиан ms": +pick(0.5).toFixed(1),
        "p95 ms": +pick(0.95).toFixed(1),
        "Хамгийн удаан ms": +ms[ms.length - 1].toFixed(1),
        "Хүсэлт/сек": +(all.length / total).toFixed(0),
        "Эх үүсвэр": `MYSQL ${count("MYSQL")} / REDIS ${count("REDIS")}`,
    };
}

(async () => {
    console.log(`${USERS} хэрэглэгч x ${PER_USER} хүсэлт = ${USERS * PER_USER} хүсэлт тест бүрт\n`);
    const cookies = await Promise.all(Array.from({ length: USERS }, login));

    // кээшийг урьдчилан дүүргэх
    if (ONLY !== "search") await fetch(BASE + "/goodlist.php", { headers: { Cookie: cookies[0] } });
    await fetch(BASE + "/goodsearch.php?search=" + SEARCH, { headers: { Cookie: cookies[0] } });

    const rows = [];
    if (ONLY !== "search") {
        rows.push(await run("List - MySQL", BASE + "/goodlist.php?cache=off", cookies));
        rows.push(await run("List - Redis", BASE + "/goodlist.php", cookies));
    }
    rows.push(await run("Search - MySQL", BASE + "/goodsearch.php?cache=off&search=" + SEARCH, cookies));
    rows.push(await run("Search - Redis", BASE + "/goodsearch.php?search=" + SEARCH, cookies));
    console.table(rows);
})().catch(e => { console.error(e.message); process.exit(1); });
