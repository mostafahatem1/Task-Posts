import dayjs from "dayjs";
import relativeTime from "dayjs/plugin/relativeTime";
dayjs.extend(relativeTime);

import './bootstrap';

if (window.Laravel.role == "admin") {
    window.Echo.private(
        "App.Models.Admin." + window.Laravel.adminId
    ).notification((notification) => {

        const time = notification.created_at
            ? dayjs(notification.created_at).fromNow()
            : "now";

        // Prepend to the notification list container
        $("#notification-list").prepend(`
            <a class="dropdown-item d-flex align-items-center" href="${
                notification.link ?? "#"
            }">
                <div class="mr-3">
                    <div class="icon-circle bg-primary">
                        <i class="fas fa-file-alt text-white"></i>
                    </div>
                </div>
                <div>
                    <div class="small text-gray-500">${time}</div>
                    <span class="font-weight-bold">${
                        notification.title ?? "New Notification"
                    }</span>
                    <div>${notification.user ?? ""}</div>
                </div>
            </a>
        `);
        // Remove "No alerts" message if present
        $(
            "#notification-list .dropdown-item.text-center.small.text-gray-500"
        ).remove();

        let $count = $("#unread-count");
        if ($count.length === 0) {

            $("#alertsDropdown").append(`
                <span id="unread-count" class="badge badge-danger badge-counter">1</span>
            `);
        } else {

            let count = parseInt($count.text()) || 0;
            count++;
            $count.text(count).show();
        }
    });
}
