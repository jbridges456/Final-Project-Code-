# AbilityConnect Testing Plan

This plan is included so the project can be tested and the results can be recorded before submission. Do not mark a test as passed until it has been run on the local PHP/MySQL server.

## 1. Reliability testing

| Test | Steps | Expected result | Result to record |
|---|---|---|---|
| Database connection | Import `setup.sql`, start Apache and MySQL, open `index.php`. | The homepage loads and database posts appear. | Pass / Fail + screenshot |
| Account registration | Register with a new username, valid email, and password with 8+ characters. | Account is saved and profile page opens. | Pass / Fail + screenshot |
| Duplicate account | Try registering with the same email again. | A clear error appears and no duplicate account is created. | Pass / Fail |
| Login/logout | Log in with the registered account, then log out. | Profile is available while signed in; logout returns to homepage. | Pass / Fail |
| Post persistence | Create a post, refresh the community page, then log out and back in. | The post remains in the database and appears in the feed. | Pass / Fail + screenshot |

## 2. Accuracy testing

| Test | Steps | Expected result | Result to record |
|---|---|---|---|
| Database display | Create a post with a unique phrase such as `Testing post 123`. | The exact post text and correct username appear on the feed. | Pass / Fail |
| JSON response | Open `posts_json.php`. | Valid JSON is returned with post IDs, usernames, content, and dates. | Pass / Fail + screenshot |
| JSON page | Open `json.php`. | The same database posts are displayed from the JSON endpoint. | Pass / Fail |
| XML response | Open `posts_xml.php`. | Valid XML is returned with one `<post>` element per database post. | Pass / Fail + screenshot |
| XML page | Open `xml.php`. | The same database posts are displayed from the XML endpoint. | Pass / Fail |
| Search accuracy | Search for a word in one post, then search for a word that is not present. | Matching posts remain visible; nonmatching posts are hidden and the no-results message appears. | Pass / Fail |

## 3. User interface testing

| Test | Steps | Expected result | Result to record |
|---|---|---|---|
| Navigation | Use every menu link from the homepage and return using the logo. | Each link opens the correct page without a broken page. | Pass / Fail |
| Mobile layout | Resize the browser to a narrow phone-sized width. | Navigation, cards, and forms fit the screen without horizontal scrolling. | Pass / Fail + screenshot |
| Keyboard access | Use Tab, Shift+Tab, Enter, and Space to navigate controls. | Focus is visible and links/buttons can be used without a mouse. | Pass / Fail |
| Text size | Press A+ and move to another page. | Text becomes larger and the setting stays active. | Pass / Fail |
| High contrast | Turn on High contrast and move to another page. | Contrast setting is active and the button reports its pressed state. | Pass / Fail |
| Form feedback | Submit an empty form or a password shorter than 8 characters. | Browser/jQuery validation prevents invalid submission and explains what needs fixing. | Pass / Fail |

## Evidence to capture

Take screenshots after actually running the tests. Recommended evidence:
1. Homepage with the navigation visible.
2. Community feed showing a post retrieved from MySQL.
3. Successful registration or logged-in profile.
4. JSON page and raw JSON endpoint.
5. XML page and raw XML endpoint.
6. Search result and no-results state.
7. High-contrast or larger-text setting.
8. A narrow/mobile browser view.

A short local demo video can show: homepage → register/login → create a post → community search → JSON page → XML page → accessibility controls → logout. Do not claim tests passed until you have run them and captured the evidence.
