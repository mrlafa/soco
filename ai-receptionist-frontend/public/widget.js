(function () {
  var script = document.currentScript;
  var key = script && script.getAttribute("data-ai-receptionist");
  var button = document.createElement("button");
  button.innerText = "Chat";
  button.style.cssText = "position:fixed;right:20px;bottom:20px;z-index:99999;border:0;border-radius:999px;background:#2563eb;color:white;padding:14px 18px;font:600 14px system-ui;box-shadow:0 12px 30px rgba(37,99,235,.35)";
  var panel = document.createElement("div");
  panel.style.cssText = "display:none;position:fixed;right:20px;bottom:76px;z-index:99999;width:320px;max-width:calc(100vw - 40px);border:1px solid #e2e8f0;border-radius:16px;background:white;box-shadow:0 18px 60px rgba(15,23,42,.18);overflow:hidden;font:14px system-ui";
  panel.innerHTML = '<div style="padding:14px 16px;background:#2563eb;color:white;font-weight:700">AI Receptionist</div><div id="air-log" style="height:220px;overflow:auto;padding:14px;color:#334155">Hi, how can we help today?</div><form id="air-form" style="display:flex;gap:8px;padding:12px;border-top:1px solid #e2e8f0"><input id="air-input" style="flex:1;border:1px solid #cbd5e1;border-radius:10px;padding:9px" placeholder="Type a message"/><button style="border:0;border-radius:10px;background:#2563eb;color:white;padding:0 12px">Send</button></form>';
  button.onclick = function () { panel.style.display = panel.style.display === "none" ? "block" : "none"; };
  document.body.appendChild(button);
  document.body.appendChild(panel);
  panel.querySelector("#air-form").onsubmit = async function (event) {
    event.preventDefault();
    var input = panel.querySelector("#air-input");
    var log = panel.querySelector("#air-log");
    var message = input.value.trim();
    if (!message) return;
    log.innerHTML += "<div style='margin-top:10px'><b>You:</b> " + message.replace(/[<>&]/g, "") + "</div>";
    input.value = "";
    try {
      var res = await fetch((script.src || "").replace("/widget.js", "/api/chat/message"), {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ embed_key: key, session_id: localStorage.getItem("air_session") || (Date.now() + ""), message: message })
      });
      var data = await res.json();
      log.innerHTML += "<div style='margin-top:10px'><b>AI:</b> " + String(data.reply || "Thanks, we will follow up.").replace(/[<>&]/g, "") + "</div>";
    } catch (e) {
      log.innerHTML += "<div style='margin-top:10px;color:#dc2626'>Unable to send right now.</div>";
    }
  };
})();
