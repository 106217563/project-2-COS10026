<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="../styles/styles.css" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <title>Job Application</title>
</head>

<body class="body-apply">
  <header class="nav-bar">
    <div class="logo">
      <img
        src="../images/dia-logo.png"
        width="50"
        height="50"
        alt="Laubran Gems Logo" />
      <div class="co-container">
        <span class="co-name">Laubran Gems</span>
      </div>
    </div>

    <input type="checkbox" id="menu-toggle" class="menu-toggle" />
    <label for="menu-toggle" class="menu-icon">&#9776;</label>

    <nav class="nav-links">
      <a href="index.html">Home</a>
      <a href="about.html">About</a>
      <a href="jobs.html">Jobs</a>
      <a href="apply.html">Apply</a>
    </nav>
  </header>

  <main>
    <div class="head-title-container">
      <h1 class="head-title">Want to become a gem?</h1>
    </div>

    <div class="job-box-container">
      <div class="job-box">
        <h2>ML-945 - Senior Machine Learning Engineer</h2>
        <p>Design, build, and deploy scalable AI models and systems</p>
      </div>
      <div class="job-box">
        <h2>DS-303 - Data Scientist</h2>
        <p>
          Data exploration, building predictive models, and delivering
          strategic business insights
        </p>
      </div>
      <div class="job-box">
        <h2>AR-420 - AI Research Scientist</h2>
        <p>
          Lead the exploration and development of advanced machine learning
          algorithms
        </p>
      </div>
      <div class="job-box">
        <h2>CV-777 - Computer Vision Engineer</h2>
        <p>
          Develop and deploy algorithms for processing and analyzing visual
          products
        </p>
      </div>
      <div class="job-box">
        <h2>ML-888 - MLOps and DevOps Engineer</h2>
        <p>
          Build, automate, and manage Machine Learning deployment pipelines
        </p>
      </div>
      <div class="job-box">
        <h2>AM-211 - AI Product Manager</h2>
        <p>
          Shaping the strategy and development roadmap for AI-based products
        </p>
      </div>
    </div>

    <div id="form"></div>

    <div class="form">
      <div class="form-header">
        <h1>JOIN US</h1>
        <h2>Here we are seeking for the gems in this technology era</h2>
      </div>
      <div>
        <form action="formtest.php" method="post">
          <div>
            <span class="form-title">Personal Information</span>
            <label class="personal-label">First Name <span class="star-icon">*</span><input
                type="text"
                name="firstname"
                placeholder="Enter your first name"
                class="text-input"
                required
                pattern="[A-Za-z ]{1,20}$" /></label>
            <label class="personal-label">Last Name <span class="star-icon">*</span><input
                type="text"
                name="lastname"
                placeholder="Enter your last name"
                class="text-input"
                required
                pattern="[A-Za-z ]{1,20}$" /></label>
            <label class="personal-label">
              Date of Birth <span class="star-icon">*</span>
              <input
                type="text"
                name="dob"
                placeholder="Enter your date of birth"
                class="text-input"
                required
                pattern="[A-Za-z ]{1,20}$" />
            </label>
            <fieldset>
              <legend>Gender <span class="star-icon">*</span></legend>
              <label class="personal-label">Male<input
                  type="radio"
                  name="gender"
                  required
                  value="male"
                  class="radio-input" /></label>
              <label class="personal-label">Female<input
                  type="radio"
                  name="gender"
                  value="female"
                  class="radio-input" /></label>
              <label class="personal-label">Other<input
                  type="radio"
                  name="gender"
                  value="other"
                  class="radio-input" /></label>
            </fieldset>
            <label class="personal-label">Street Address <span class="star-icon">*</span><input
                type="text"
                name="streetaddress"
                placeholder="Enter your address"
                class="text-input"
                required
                pattern=".{1,40}$" /></label>
            <label class="personal-label">Suburb/Town <span class="star-icon">*</span>
              <input
                type="text"
                name="suburb"
                placeholder="Enter your suburb"
                class="text-input"
                required
                pattern=".{1,40}$" /></label>
            <label class="personal-label">
              State <span class="star-icon">*</span>
              <select name="state" required>
                <option value="">Please Select Your State</option>
                <option value="vic">VIC</option>
                <option value="nsw">NSW</option>
                <option value="qld">QLD</option>
                <option value="nt">NT</option>
                <option value="wa">WA</option>
                <option value="sa">SA</option>
                <option value="tas">TAS</option>
                <option value="act">ACT</option>
              </select>
            </label>
          </div>

          <div>
            <span class="form-title">Contact Information</span>
            <label class="personal-label">Email <span class="star-icon">*</span><input
                type="text"
                name="email"
                placeholder="Enter your email"
                class="text-input"
                required
                pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" /></label>
            <label class="personal-label">Phone Number <span class="star-icon">*</span><input
                type="text"
                name="phone"
                placeholder="Enter your phone number"
                class="text-input"
                required
                pattern="[0-9]{9,12}" /></label>
          </div>

          <div>
            <span class="form-title">Job References</span>
            <label class="personal-label">
              Position <span class="star-icon">*</span>
              <select name="position">
                <option value="">Please Select Your Position</option>
                <option value="ml945">
                  Senior Machine Learning Engineer
                </option>
                <option value="ds303">Data Scientist</option>
                <option value="ar420">AI Research Scientist</option>
                <option value="cv777">Computer Vision Engineer</option>
                <option value="ml888">MLOps and DevOps Engineer</option>
                <option value="am211">AI Product Manager</option>
              </select>
            </label>
            <fieldset>
              <legend>
                Required Skills <span class="star-icon">*</span>
              </legend>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="python"
                  class="checkbox-input" />Python</label>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="machine-learning"
                  class="checkbox-input" />Machine Learning</label>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="deep-learning"
                  class="checkbox-input" />Deep Learning</label>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="tensorflow"
                  class="checkbox-input" />TensorFlow</label>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="pytorch"
                  class="checkbox-input" />PyTorch</label>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="data-analysis"
                  class="checkbox-input" />Data Analysis</label>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="statistics"
                  class="checkbox-input" />Statistics</label>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="nlp"
                  class="checkbox-input" />Natural Language Processing</label>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="computer-vision"
                  class="checkbox-input" />Computer Vision</label>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="sql"
                  class="checkbox-input" />SQL</label>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="cloud-platforms"
                  class="checkbox-input" />Cloud Platforms (AWS/Azure/GCP)</label>
              <label class="skills-label"><input
                  type="checkbox"
                  name="skills[]"
                  value="git"
                  class="checkbox-input" />Git/Version Control</label>
            </fieldset>
            <label class="personal-label">Other Skills<textarea
                id="other-skills"
                name="other-skills"
                rows="4"
                cols="50"
                placeholder="Enter if you have any other skills"></textarea>
            </label>
          </div>
          <div class="actions">
            <button type="submit">Submit Application</button>
            <button type="reset">Clear Form</button>
          </div>
        </form>
      </div>
    </div>
  </main>
  <footer class="main-footer">
    <div class="footer-grid-container">
      <div class="footer-about">
        <div class="logo mb-4">
          <img
            src="../images/dia-logo.png"
            width="50"
            height="50"
            alt="Laubran Gems Logo" />
          <div class="co-container-footer">
            <span class="co-name-footer">Laubran</span>
            <span class="co-name-footer">Gems</span>
          </div>
        </div>
        <p class="footer-subhead">
          Pioneering ethical AI and scalable cloud solutions since 2025. Code
          the future with us.
        </p>
      </div>

      <div class="footer-links">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="about.html">About Us</a></li>
          <li><a href="jobs.html">Open Roles</a></li>
          <li><a href="index.html#mission">Our Mission</a></li>
          <li><a href="index.html#culture">Our Culture</a></li>
        </ul>
      </div>

      <div class="footer-contact">
        <h4 class="font-bold text-lg mb-4 text-white">Contact Us</h4>
        <ul>
          <li>
            <a href="mailto:106214726@student.swin.edu.au">Tran Cao Tri</a>
          </li>
          <li>
            <a href="mailto:106217563@student.swin.edu.au">Ngo Gia Hy</a>
          </li>
          <li>
            <a href="mailto:106216641@student.swin.edu.au">Chau Chanh Nghi</a>
          </li>
          <li>
            <a href="mailto:106219860@student.swin.edu.au">Nguyen Hoang Long Giang</a>
          </li>
        </ul>
      </div>

      <div class="footer-social">
        <h4 class="font-bold text-lg mb-4 text-white">Connect</h4>
        <div class="social-icons">
          <a href="mailto:106217563@student.swin.edu.au"><i class="fa fa-envelope"></i></a>
          <a
            href="https://ngogiahysb-1759844327556.atlassian.net/jira/software/projects/SMS/boards/1"
            target="_blank"><i class="fab fa-atlassian"></i></a>
          <a
            href="https://github.com/WebTechnologyProject-Sep2025/projectpart1-groupass1-1-cos10026-1-group-2"
            target="_blank"><i class="fab fa-github"></i></a>
        </div>
      </div>
    </div>
  </footer>
</body>

</html>