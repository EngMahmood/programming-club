console.log("calculator loaded");

const POINTS_PER_HOUR = 10;
const WORKSHOP_BONUS = 20;

const WORKSHOPS = [
  { id: "html", title: "أساسيات HTML و CSS", level: "beginner", sessions: 3, hoursPerSession: 4 },
  { id: "git", title: "أساسيات Git و GitHub", level: "beginner", sessions: 2, hoursPerSession: 4 },
  { id: "layout", title: "تخطيط Flexbox و Grid", level: "intermediate", sessions: 3, hoursPerSession: 4 },
  { id: "js", title: "مقدمة في JavaScript", level: "beginner", sessions: 4, hoursPerSession: 4 },
  { id: "ui", title: "بناء واجهات تفاعلية", level: "intermediate", sessions: 3, hoursPerSession: 4 },
  { id: "team", title: "العمل الجماعي وبناء المشاريع", level: "advanced", sessions: 2, hoursPerSession: 4 }
];

const CERTIFICATES = [
  { name: "ذهبية", minRate: 90 },
  { name: "فضية", minRate: 75 },
  { name: "برونزية", minRate: 50 }
];

const getMaxHours = (workshop) => workshop.sessions * workshop.hoursPerSession;

function toHours(rawValue, maxHours) {
  const value = parseFloat(rawValue);
  if (Number.isNaN(value) || value < 0) return 0;
  return Math.min(value, maxHours);
}

function getLevelName(level) {
  switch (level) {
    case "beginner":
      return "مبتدئ";
    case "intermediate":
      return "متوسط";
    case "advanced":
      return "متقدم";
    default:
      return "عام";
  }
}

function getCertificate(rate) {
  const found = CERTIFICATES.find((cert) => rate >= cert.minRate);
  return found ? found.name : "لا توجد شهادة";
}

function getNextCertificate(rate) {
  const ascending = [...CERTIFICATES].reverse();
  return ascending.find((cert) => rate < cert.minRate) || null;
}

function describeWorkshop({ title, level, attendedHours, maxHours }) {
  return `${title} (${getLevelName(level)}): ${attendedHours} / ${maxHours} ساعة`;
}

function renderBreakdownRows(results) {
  const tbody = document.getElementById("breakdown-body");
  const template = document.getElementById("breakdown-row-template");
  if (!tbody || !template) return;

  tbody.textContent = "";

  for (const item of results) {
    const row = template.content.firstElementChild.cloneNode(true);
    const cells = row.querySelectorAll("td");
    if (cells.length >= 4) {
      cells[0].textContent = item.title;
      cells[1].textContent = getLevelName(item.level);
      cells[2].textContent = `${item.attendedHours} / ${item.maxHours}`;
      cells[3].textContent = item.attendedHours === item.maxHours ? "مكتملة" : "قيد المتابعة";
    }
    tbody.append(row);
  }
}

function calculate() {
  const nameInput = document.getElementById("member-name");
  const cleanName = (nameInput ? nameInput.value : "").trim();
  const firstName = (cleanName.split(/\s+/)[0]) || "عضو النادي";

  const results = [];

  for (const workshop of WORKSHOPS) {
    const maxHours = getMaxHours(workshop);
    const input = document.getElementById(`hours-${workshop.id}`);
    const attendedHours = toHours(input ? input.value : 0, maxHours);
    results.push({
      ...workshop,
      maxHours,
      attendedHours
    });
  }

  const totalHours = results.map((r) => r.attendedHours).reduce((sum, h) => sum + h, 0);
  const totalMaxHours = results.map((r) => r.maxHours).reduce((sum, h) => sum + h, 0);
  const completedCount = results.filter((r) => r.attendedHours === r.maxHours).length;
  const totalPoints = totalHours * POINTS_PER_HOUR + completedCount * WORKSHOP_BONUS;
  const attendanceRate = totalMaxHours > 0 ? (totalHours / totalMaxHours) * 100 : 0;
  const averageHours = results.length > 0 ? totalHours / results.length : 0;

  const topWorkshop = results.reduce((best, item) =>
    item.attendedHours > best.attendedHours ? item : best
  );
  const { title: topTitle } = topWorkshop;

  const certificate = getCertificate(attendanceRate);
  const nextCert = getNextCertificate(attendanceRate);

  let message = `أهلاً ${firstName}، سجل حضورك جاهز.`;
  if (totalHours === 0) {
    message = `أهلاً ${firstName}، أدخل ساعات حضورك لحساب النتيجة.`;
  } else if (nextCert) {
    const neededHours = Math.ceil((nextCert.minRate / 100) * totalMaxHours - totalHours);
    const safeNeeded = Math.max(neededHours, 1);
    const unit = safeNeeded === 1 ? "ساعة" : "ساعات";
    message = `أهلاً ${firstName}، تحتاج إلى ${safeNeeded} ${unit} للوصول إلى الشهادة ${nextCert.name}.`;
  } else {
    message = `أهلاً ${firstName}، وصلت إلى أعلى مستوى شهادة.`;
  }

  document.getElementById("member-greeting").textContent = firstName;
  document.getElementById("total-hours").textContent = `${totalHours} / ${totalMaxHours}`;
  document.getElementById("total-points").textContent = String(totalPoints);
  document.getElementById("attendance-rate").textContent = `${attendanceRate.toFixed(1)}%`;
  document.getElementById("average-hours").textContent = averageHours.toFixed(1);
  document.getElementById("top-workshop").textContent = topTitle;
  document.getElementById("completed-count").textContent = String(completedCount);
  document.getElementById("certificate-level").textContent = certificate;
  document.getElementById("result-message").textContent = message;

  const progressBar = document.getElementById("progress-bar");
  if (progressBar) {
    progressBar.style.width = `${Math.min(Math.max(attendanceRate, 0), 100)}%`;
  }

  const resultCard = document.querySelector(".result-card");
  if (resultCard) {
    resultCard.classList.remove("tier-gold", "tier-silver", "tier-bronze");
    if (certificate === "ذهبية") resultCard.classList.add("tier-gold");
    else if (certificate === "فضية") resultCard.classList.add("tier-silver");
    else if (certificate === "برونزية") resultCard.classList.add("tier-bronze");
  }

  renderBreakdownRows(results);

  console.group(`ملخص ${firstName}`);
  results.forEach((item) => console.log(describeWorkshop(item)));
  console.groupEnd();
}

const calcForm = document.getElementById("calc-form");
if (calcForm) {
  calcForm.addEventListener("input", calculate);
}

const calcBtn = document.getElementById("calc-btn");
if (calcBtn) {
  calcBtn.addEventListener("click", calculate);
}

calculate();
