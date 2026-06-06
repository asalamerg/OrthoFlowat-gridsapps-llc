مرحبًا {{ $appointment->client_name }}،

تم تأكيد جلستك الاستشارية.

- المستشار: {{ $appointment->consultant->name }}
- التاريخ: {{ $appointment->appointment_time }}
- رابط الجلسة: <a href="{{ $appointment->meeting_link }}">{{ $appointment->meeting_link }}</a>

نتطلع للقاءك.
