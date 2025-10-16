<!-- ✅ News Ticker Section -->
<div class="news-ticker-wrapper" style="
    overflow: hidden;
    background-color: #029760;
    border-top: 1px solid #027851;
    border-bottom: 1px solid #027851;
    padding: 10px 0;
    font-family: 'Poppins', 'Segoe UI', 'Roboto', sans-serif;
">
  <div class="news-ticker">
    <span style="margin-right: 60px;">
      📢 <a href="admission-overview.php" style="color: #FFD700; font-weight: 600; text-decoration: none;">Admission Open</a> for Session 2026‑27 — <a href="online-registration.php" style="color: #FFD700; font-weight: 600; text-decoration: none;">Register Now</a>
    </span>
    
    <span style="margin-right: 60px;">
      📝 Last date for <a href="CBSC_Doc/Std1to10th.pdf" style="color: #FFD700; font-weight: 600; text-decoration: none;">application</a>: <strong>30 October 2025</strong>
    </span>
    
    <span style="margin-right: 60px;">
      🎓 New course introduced: <em>Science with Computer</em>
    </span>
    
    <span style="margin-right: 60px;">
      📌 Download <a href="CBSC_Doc/Std1to10th.pdf" style="color: #FFD700; font-weight: 600; text-decoration: none;">admission form</a> from the <a href="admission-overview.php" style="color: #FFD700; font-weight: 600; text-decoration: none;">Admission</a> page
    </span>
  </div>
</div>

<style>
  /* ✅ Animation Keyframes */
  @keyframes scroll-left {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
  }

  /* ✅ Ticker Style */
  .news-ticker {
    white-space: nowrap;
    display: inline-block;
    font-size: 15px;
    color: #ffffff;
    font-weight: 500;
    animation: scroll-left 35s linear infinite;
  }

  /* ✅ Pause scroll on hover of parent wrapper */
  .news-ticker-wrapper:hover .news-ticker {
    animation-play-state: paused;
    cursor: pointer;
  }

  /* ✅ Link Hover Style */
  .news-ticker a:hover {
    color: #fff;
    background-color: rgba(255, 215, 0, 0.2);
    padding: 2px 4px;
    border-radius: 3px;
  }
</style>
