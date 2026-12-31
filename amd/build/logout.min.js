// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Log out with the mascot: a "Yakin mau keluar?" dialog before logging out, and a goodbye card on the login
 * page afterwards. The goodbye card only shows when the user logged out through the dialog: confirming sets
 * a cookie that lives two minutes, and the login page removes it as soon as it reads it.
 *
 * @module     theme_ruangbelajar/logout
 * @copyright  2026 the theme_ruangbelajar authors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define([], function() {
    var COOKIE = 'rbt_bye';

    return {
        /**
         * Logged-in pages: open the dialog instead of following a log out link.
         */
        init: function() {
            var dialog = document.getElementById('rbt-logout');
            if (!dialog || typeof dialog.showModal !== 'function') {
                return; // Old browser: the link logs out straight away.
            }
            var go = dialog.querySelector('[data-rbt-logout="go"]');
            var stay = dialog.querySelector('[data-rbt-logout="stay"]');

            document.addEventListener('click', function(e) {
                var link = e.target.closest ? e.target.closest('a[href*="/login/logout.php"]') : null;
                if (!link || dialog.contains(link) || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) {
                    return;
                }
                e.preventDefault();
                e.stopPropagation();
                var url = new URL(link.href, window.location.href);
                url.searchParams.set('loginpage', '1'); // Straight to the login page, where the goodbye card is.
                go.href = url.toString();
                go.classList.remove('disabled');
                go.removeAttribute('aria-disabled');
                dialog.showModal();
                stay.focus();
            }, true);

            stay.addEventListener('click', function() {
                dialog.close();
            });
            // A click on the dimmed backdrop closes the dialog too.
            dialog.addEventListener('click', function(e) {
                if (e.target === dialog) {
                    dialog.close();
                }
            });
            go.addEventListener('click', function() {
                document.cookie = COOKIE + '=1; path=/; max-age=120; SameSite=Lax';
                go.classList.add('disabled');
                go.setAttribute('aria-disabled', 'true');
            });
        },

        /**
         * Login page: show the goodbye card once, right after logging out.
         */
        bye: function() {
            var card = document.getElementById('rbt-bye');
            if (!card || document.cookie.split('; ').indexOf(COOKIE + '=1') === -1) {
                return;
            }
            document.cookie = COOKIE + '=; path=/; max-age=0; SameSite=Lax';
            card.hidden = false;
            window.requestAnimationFrame(function() {
                card.classList.add('is-shown');
            });
            var timer = null;
            var close = function() {
                window.clearTimeout(timer);
                card.classList.remove('is-shown');
                window.setTimeout(function() {
                    card.hidden = true;
                }, 250);
            };
            card.querySelector('[data-rbt-bye="close"]').addEventListener('click', close);
            timer = window.setTimeout(close, 8000);
            // Keep it while the user is reading it.
            card.addEventListener('mouseenter', function() {
                window.clearTimeout(timer);
            });
        }
    };
});
