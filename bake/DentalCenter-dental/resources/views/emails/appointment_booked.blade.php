مرحبًا {{ $appointment->client_name }}،

تم استلام طلب حجز جلستك بنجاح. سيتم التواصل معك لتأكيد الموعد.

تفاصيل الجلسة:
- المستشار: {{ $appointment->consultant->name }}
- التاريخ والوقت: {{ $appointment->appointment_time }}

شكرًا لدعمك.
