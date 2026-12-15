const { execSync } = require("child_process");
const BASE = "http://localhost/lab/lab09";
const LEVELS = (process.argv[2] || "10,25,50").split(",").map(Number);
const POLLS = Number(process.env.POLLS || 2);
const MYSQL = process.env.MYSQL || "/opt/lampp/bin/mysql";
const STEPS = ["Дэлгүүр", "Сагслах", "Сагс", "Захиалах (QPay)", "Төлбөр шалгах (QPay)", "Төлөх", "Цуцлах (QPay)"];

function reset() {
    execSync(`${MYSQL} -uroot webprogramming < ${__dirname}/reset.sql`);
}

function sql(q) {
    return execSync(`${MYSQL} -uroot -N webprogramming -e "${q}"`).toString().trim();
}

class User {
    constructor(n) {
        this.n = n;
        this.cookie = "";
        this.log = [];
    }

    async req(step, path, form) {
        const t = performance.now();
        const opt = { redirect: "manual", headers: { Cookie: this.cookie } };
        if (form) {
            opt.method = "POST";
            opt.headers["Content-Type"] = "application/x-www-form-urlencoded";
            opt.body = new URLSearchParams(form).toString();
        }
        let res, body = "";
        try {
            res = await fetch(BASE + path, opt);
            body = await res.text();
        } catch (e) {
            this.log.push({ step, ms: performance.now() - t, ok: false });
            return { status: 0, location: "", body };
        }
        const ms = performance.now() - t;
        const set = res.headers.get("set-cookie");
        if (set) this.cookie = set.split(";")[0];
        const location = res.headers.get("location") || "";
        this.log.push({ step, ms, ok: res.status === 200 || res.status === 302 });
        return { status: res.status, location, body };
    }

    async shop(productid) {
        await this.req("Дэлгүүр", "/shop.php");
        await this.req("Сагслах", "/cart.php", { action: "add", productid, qty: 1 });
        await this.req("Сагс", "/cart.php");
        const r = await this.req("Захиалах (QPay)", "/checkout.php", {});
        const m = r.location.match(/pay\.php\?id=(\d+)/);
        if (!m) {
            this.log[this.log.length - 1].ok = false;
            this.soldOut = r.location.includes("error=stock");
            return null;
        }
        const page = await this.req("Захиалах (QPay)", "/pay.php?id=" + m[1]);
        if (!page.body.includes("qr-box")) {
            this.log[this.log.length - 2].ok = false;
            return null;
        }
        return m[1];
    }

    async run() {
        const id = await this.shop(1 + (this.n % 4));
        if (!id) return;
        for (let i = 0; i < POLLS; i++) {
            const r = await this.req("Төлбөр шалгах (QPay)", "/pay.php?id=" + id);
            if (!r.body.includes("qr-box")) this.log[this.log.length - 1].ok = false;
        }
        if (this.n % 2 === 0) {
            await this.req("Төлөх", "/testpay.php", { id });
        } else {
            await this.req("Цуцлах (QPay)", "/cancel.php", { id });
        }
    }
}

function stats(list) {
    const ms = list.map(r => r.ms).sort((a, b) => a - b);
    const pick = p => ms[Math.min(ms.length - 1, Math.floor(ms.length * p))];
    return {
        "Хүсэлт": ms.length,
        "Алдаа": list.filter(r => !r.ok).length,
        "Дундаж ms": +(ms.reduce((a, b) => a + b, 0) / ms.length).toFixed(0),
        "Медиан ms": +pick(0.5).toFixed(0),
        "p95 ms": +pick(0.95).toFixed(0),
        "Хамгийн удаан ms": +ms[ms.length - 1].toFixed(0),
    };
}

async function level(n) {
    reset();
    const users = Array.from({ length: n }, (_, i) => new User(i));
    const t = performance.now();
    await Promise.all(users.map(u => u.run()));
    const sec = (performance.now() - t) / 1000;
    const all = users.flatMap(u => u.log);
    return { users, all, sec };
}

async function race(n) {
    reset();
    const users = Array.from({ length: n }, (_, i) => new User(1000 + i));
    await Promise.all(users.map(u => u.shop(5)));
    const ok = users.filter(u => u.log.some(r => r.step === "Захиалах (QPay)" && r.ok) && !u.soldOut && !u.log.some(r => !r.ok)).length;
    return { ok, soldOut: users.filter(u => u.soldOut).length, stock: Number(sql("SELECT stock FROM product WHERE productid = 5")) };
}

(async () => {
    const rows = [];
    let last;
    for (const n of LEVELS) {
        process.stdout.write(`${n} хэрэглэгч ажиллаж байна...\n`);
        last = await level(n);
        rows.push({
            "Хэрэглэгч": n,
            ...stats(last.all),
            "Хүсэлт/сек": +(last.all.length / last.sec).toFixed(1),
            "Бүгд сек": +last.sec.toFixed(1),
        });
    }
    console.log("\nАчааллын түвшин бүрээр (хэрэглэгч бүр: дэлгүүр -> сагслах -> захиалах -> " + POLLS + " удаа шалгах -> төлөх эсвэл цуцлах)");
    console.table(rows);

    console.log(`\nАлхам бүрээр (${LEVELS[LEVELS.length - 1]} хэрэглэгч)`);
    console.table(STEPS.map(s => ({ "Алхам": s, ...stats(last.all.filter(r => r.step === s)) })).filter(r => r["Хүсэлт"] > 0));

    const n = LEVELS[LEVELS.length - 1];
    process.stdout.write(`\nСүүлийн 5 цүнхийг ${n} хэрэглэгч зэрэг авах гэж байна...\n`);
    const r = await race(n);
    console.table([{ "Оролдсон": n, "Амжилттай": r.ok, "Дууссан гэж хариулсан": r.soldOut, "Үлдэгдэл": r.stock, "Илүү зарсан эсэх": r.stock < 0 ? "ТИЙМ" : "Үгүй" }]);
    reset();
})().catch(e => { console.error(e.message); process.exit(1); });
