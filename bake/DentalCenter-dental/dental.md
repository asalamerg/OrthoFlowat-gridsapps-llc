# Dental Center System SRS

## 1. Document Purpose

This Software Requirements Specification (SRS) defines the scope, architecture,
modules, database schema direction, Laravel backend structure, Next.js UI system,
CRM workflows, booking workflows, AI-enabled features, SEO system, and 7-day
delivery roadmap for a premium Dental Center System.

The system is designed as a custom high-value portfolio product for individual
dental clinics and dental centers. It is not positioned as a low-cost template or basic
website. It combines:

- Premium marketing website
- Dental CRM
- Smart appointment booking
- Patient management
- Doctor and staff management
- Follow-up automation
- Survey and questionnaire engine
- Reward points
- Before/After case management
- Media center
- AI assistant
- AI SEO assistant
- WhatsApp integration
- Cost calculator
- Smile simulation concept
- Mobile-first PWA experience

## 2. Product Vision

The system should become a complete digital experience platform for dental
centers. It should help clinics attract patients, explain services professionally,
manage appointments, follow up with patients, organize CRM data, improve
patient conversion, and create a premium public-facing brand.

The platform should be suitable for selling as a custom system per clinic, where
every clinic receives its own separate installation, database, content, branding, and
deployment.


## 3. Core Product Statement

**We do not build a normal dental website. We build a complete Dental Center
System that combines a premium website, CRM, booking engine, AI assistant,
SEO engine, patient journey, and operational workflows for modern dental
clinics.**

## 4. Target Users

**4.1 Public Website Visitors**

- Potential patients
- Returning patients
- Visitors researching dental services
- Users looking for booking or consultation
- Users interested in smile improvement, implants, whitening, orthodontics, or
    snoring/sleep-related dental services

**4.2 Patients**

- People who book appointments
- People who submit surveys
- People who interact with WhatsApp or AI assistant
- People who leave testimonials or reviews
- People who receive follow-up reminders

**4.3 Doctors**

- Dentists
- Specialists
- Consultants
- Clinical supervisors

**4.4 Administrative Staff**

- Reception staff
- Call center staff
- Follow-up staff
- Appointment coordinators
- Marketing/content staff
- Website managers


**4.5 Management**

- Clinic owner
- Branch manager
- Operations manager
- Marketing manager

## 5. Main System Roles

**5.1 Super Admin**

Full access to the system, settings, modules, roles, and data.

**5.2 Clinic Admin**

Manages clinic settings, website content, doctors, staff, services, bookings, CRM,
and reports.

**5.3 Doctor**

Views assigned appointments, assigned patients, treatment notes, patient history,
images, and follow-up actions.

**5.4 Receptionist**

Manages appointments, patient registration, confirmations, cancellations,
rescheduling, and front-desk notes.

**5.5 Follow-Up Officer**

Handles patient follow-up, missed appointments, post-treatment communication,
satisfaction surveys, reminders, and WhatsApp messages.

**5.6 Content / Marketing Manager**

Manages website pages, blogs, media center, SEO metadata, service content,
testimonials, before/after cases, and campaign pages.

**5.7 Patient**

Uses public website, booking form, surveys, testimonials, and potentially a simple
patient portal in later versions.


## 6. High-Level System Layers

**6.1 Public Website Layer**

Built with Next.js. It includes all marketing and patient-facing pages.

**6.2 Admin Dashboard Layer**

Laravel-powered backend dashboard, or Laravel API with a dashboard front-end,
used for CRM, booking, patients, staff, content, and operations.

**6.3 API Layer**

Laravel REST API used by the public website, booking forms, dashboards, AI
tools, WhatsApp integrations, and PWA features.

**6.4 AI Services Layer**

Optional AI modules for chat assistant, content assistant, SEO assistant, follow-up
suggestions, and smile simulation concept.

**6.5 Communication Layer**

WhatsApp API, email, SMS, and system notifications.

**6.6 Storage Layer**

Stores patient files, before/after images, doctor images, blog images, media
content, documents, and optional treatment images.

## 7. Core Modules Overview

The system should include the following modules:

1. Website CMS Module
2. Services Module
3. Doctors and Team Module
4. Patient Journey Module
5. Before/After Cases Module
6. Smart Booking Module
7. Patient CRM Module
8. Leads CRM Module


9. Staff and Roles Module
10. Appointment Calendar Module
11. Follow-Up Automation Module
12. WhatsApp Notification Module
13. AI Chat Assistant Module
14. AI SEO Assistant Module
15. Blog and SEO Module
16. Survey / Questionnaire Module
17. Testimonials and Reviews Module
18. Reward Points Module
19. Media Center Module
20. Cost Calculator Module
21. Smile Simulation Module
22. Reports and Analytics Module
23. PWA / Mobile Experience Module
24. Settings and Configuration Module

# PART A — WEBSITE MODULES

## 8. Website CMS Module

**8.1 Purpose**

Allows the clinic to manage the public website content without developer
intervention.

**8.2 Functional Requirements**

- Manage homepage sections
- Manage page banners
- Manage About page content
- Manage Contact page details
- Manage footer and menu links
- Manage CTA blocks
- Manage image assets
- Manage multilingual content
- Manage SEO metadata per page

**8.3 Pages to Support**


- Home
- About Us
- Services
- Service Detail
- Before & After
- Doctors
- Doctor Profile
- Media Center
- Blog
- Blog Detail
- Smile Assessment / Survey
- Contact
- Book Appointment
- Privacy Policy
- Terms

## 9. Home Page Module

**9.1 Required Sections**

- Hero section
- Trust metrics
- Why Choose Us
- Featured Services
- Patient Journey
- Before/After preview
- Doctors preview
- Technologies / equipment
- Testimonials
- Media Center preview
- Blog preview
- CTA strip
- Contact / quick booking
- Footer

**9.2 Required Admin Controls**

- Enable/disable sections
- Reorder sections
- Edit titles and subtitles
- Upload section images


- Choose CTA labels and links
- Manage stats and trust numbers

## 10. About Page Module

**10.1 Purpose**

Build clinic credibility and humanize the brand.

**10.2 Sections**

- About hero
- Clinic story
- Mission and values
- Founder message
- Clinic timeline
- Awards and certifications
- Facility standards
- Team culture
- CTA to book

## 11. Services Module

**11.1 Purpose**

Manage dental services and service detail pages.

**11.2 Service Categories**

Suggested categories:

- Dental Implants
- Cosmetic Dentistry
- Veneers
- Orthodontics
- Teeth Whitening
- Gum Treatment
- Oral Surgery
- Pediatric Dentistry
- Restorative Dentistry
- Preventive Dentistry
- Snoring / Sleep Dentistry if applicable


**11.3 Service Detail Page Content**

Each service should include:

- Hero title
- Short summary
- Main image
- Description
- Who this treatment is for
- Benefits
- Symptoms or indications
- Step-by-step process
- Expected duration
- Related doctors
- Before/after cases
- FAQ
- CTA
- SEO metadata

## 12. Patient Journey Module

**12.1 Purpose**

Explain how the clinic handles patients from first contact to long-term follow-up.

**12.2 Default Journey Steps**

1. Consultation and diagnosis
2. Personalized treatment plan
3. Treatment execution
4. Follow-up and long-term care

**12.3 Functional Requirements**

- Admin can create journey steps
- Each step has title, description, icon/image, order
- Steps can be assigned globally or per service
- Steps can include audio/video in advanced version

## 13. Before/After Cases Module

**13.1 Purpose**


Show treatment results professionally and visually.

**13.2 Functional Requirements**

- Add before image
- Add after image
- Add treatment type
- Add doctor
- Add patient anonymous label
- Add case notes
- Add treatment duration
- Add visibility status
- Filter cases by service
- Display as slider comparison on website

**13.3 Important Rules**

- Avoid exposing patient identity unless consent exists
- Support consent status field
- Support image watermarking if needed

## 14. Doctors and Team Module

**14.1 Purpose**

Present doctors and staff professionally.

**14.2 Doctor Profile Fields**

- Name
- Title
- Specialty
- Bio
- Education
- Certifications
- Experience years
- Languages
- Profile image
- Video intro
- Services handled
- Featured cases
- Working schedule


- Social links if needed

**14.3 Staff Profile Fields**

- Name
- Role
- Department
- Image
- Bio
- Permissions role

## 15. Testimonials and Reviews Module

**15.1 Purpose**

Collect and display patient trust signals.

**15.2 Functional Requirements**

- Add written testimonial
- Add video testimonial
- Add rating
- Link testimonial to service or doctor
- Allow patient submission form
- Admin approval before publishing
- Support review source field

## 16. Media Center Module

**16.1 Purpose**

Show clinic visibility, education, videos, interviews, and reels.

**16.2 Content Types**

- Video
- Interview
- Reel
- News
- Event
- Clinic update
- Educational media


**16.3 Fields**

- Title
- Description
- Thumbnail
- Video URL or upload
- Category
- Publish date
- SEO metadata

## 17. Blog and SEO Module

**17.1 Purpose**

Create a multilingual SEO engine for patient education and search visibility.

**17.2 Content Strategy**

The system should not generate random articles. It should support topic clusters.

Suggested clusters:

- Dental Implants
- Cosmetic Dentistry
- Teeth Whitening
- Veneers
- Orthodontics
- Gum Health
- Oral Health Tips
- Children’s Dentistry
- Dental Emergencies
- Snoring and Sleep Dentistry

**17.3 Blog Functional Requirements**

- Categories
- Tags
- Author
- Featured image
- SEO title
- Meta description
- Slug


- Language
- Related articles
- Internal links
- FAQ blocks
- Schema data
- Published/draft status

**17.4 AI SEO Assistant Requirements**

- Suggest article titles
- Generate outlines
- Suggest meta titles
- Suggest meta descriptions
- Suggest FAQ
- Suggest internal links
- Suggest image ALT text
- Detect missing metadata

## 18. Survey / Questionnaire Module

**18.1 Purpose**

Capture qualified leads through useful medical-style questionnaires.

**18.2 Survey Examples**

- Smile Assessment
- Tooth Loss Risk Check
- Implant Eligibility Check
- Orthodontic Readiness Check
- Snoring / Sleep Risk Screening
- Patient Satisfaction Survey

**18.3 Functional Requirements**

- Create survey
- Add questions
- Support question types:
    o single choice
    o multiple choice
    o text
    o number


```
o date
o rating
o image choice
```
- Add scoring logic
- Add result categories
- Capture contact details
- Convert submission to lead
- Send result by email/WhatsApp if enabled

# PART B — CRM AND OPERATIONS

# MODULES

## 19. Patient CRM Module

**19.1 Purpose**

Centralize patient data, history, communication, notes, images, rewards,
appointments, and follow-up records.

**19.2 Patient Profile Data**

- Full name
- Phone
- Email
- Gender
- Date of birth
- Address
- Emergency contact
- Medical conditions
- Allergies
- Current medications
- Dental history
- Preferred doctor
- Preferred language
- Source
- Status
- Notes


**19.3 Patient Clinical Data**

- Treatment history
- Visit history
- Doctor notes
- Uploaded images
- X-rays
- Before/after images
- Consent forms
- Survey results
- Service interest

**19.4 Patient Statuses**

- New
- Active
- Under Treatment
- Follow-Up Needed
- Completed
- Inactive
- VIP

## 20. Leads CRM Module

**20.1 Purpose**

Track users before they become patients.

**20.2 Lead Sources**

- Booking form
- Contact form
- Survey
- WhatsApp
- AI chat
- Phone call
- Referral
- Social media campaign

**20.3 Lead Stages**

- New


- Contacted
- Interested
- Waiting for Reply
- Appointment Booked
- Converted to Patient
- Lost

**20.4 Lead Fields**

- Name
- Phone
- Email
- Interested service
- Source
- Stage
- Assigned staff
- Notes
- Last contact date
- Next follow-up date

## 21. Smart Booking Module

**21.1 Purpose**

Allow patients to book appointments based on service, doctor, available time, and
clinic schedule.

**21.2 Public Booking Flow**

1. Select service
2. Select doctor or choose any available doctor
3. Select date
4. Select available time
5. Enter patient details
6. Confirm request
7. Receive WhatsApp/email confirmation

**21.3 Admin Booking Flow**

- Receptionist can create booking manually
- Assign patient or create new patient
- Select service


- Select doctor
- Select date/time
- Add notes
- Confirm status

**21.4 Appointment Statuses**

- Pending
- Confirmed
- Completed
- Cancelled
- Rescheduled
- No-Show

**21.5 Required Booking Rules**

- Service duration must be configurable
- Doctor availability must be configurable
- Clinic working hours must be configurable
- Prevent double booking
- Support buffer time between appointments
- Support manual override for admin

## 22. Calendar and Scheduling Module

**22.1 Views**

- Daily schedule
- Weekly schedule
- Monthly calendar
- Doctor calendar
- Reception view

**22.2 Filters**

- Doctor
- Service
- Status
- Branch if applicable
- Date range


## 23. Notifications and Reminders Module

**23.1 Notification Channels**

- Dashboard notification
- Email
- WhatsApp
- SMS optional

**23.2 Reminder Types**

- Appointment confirmation
- 24 - hour reminder
- 2 - hour reminder
- Missed appointment message
- Post-treatment follow-up
- Survey request
- Reward points update

## 24. Follow-Up Automation Module

**24.1 Purpose**

Make sure no patient or lead is forgotten.

**24.2 Follow-Up Scenarios**

- New lead not contacted
- Lead contacted but not booked
- Appointment completed: send care instructions
- Appointment missed: recovery workflow
- Treatment plan pending approval
- Patient due for 6-month cleaning
- Post-implant follow-up
- Satisfaction survey after visit

**24.3 Follow-Up Task Fields**

- Related patient or lead
- Assigned staff
- Follow-up type
- Due date


- Channel
- Status
- Notes

## 25. Missed Appointment Recovery Module

**25.1 Purpose**

Recover lost revenue from no-show patients.

**25.2 Workflow**

- Appointment marked No-Show
- System creates follow-up task
- WhatsApp message can be sent
- Staff can reschedule
- Track recovery result

**25.3 Recovery Statuses**

- Pending Contact
- Contacted
- Rescheduled
- Not Interested
- No Response

## 26. Reward Points Module

**26.1 Purpose**

Encourage patient loyalty and referrals.

**26.2 Reward Events**

- Completed appointment
- Referral submitted
- Referral converted
- Testimonial approved
- Survey completed
- Treatment package completed

**26.3 Fields**


- Patient
- Points amount
- Type
- Description
- Expiry date
- Related appointment or referral

**26.4 Redemption Options**

- Discount
- Free consultation
- Whitening discount
- Referral reward

## 27. Staff and Permissions Module

**27.1 Staff Types**

- Admin
- Doctor
- Receptionist
- Follow-up officer
- Content manager
- Marketing manager
- Finance staff if needed

**27.2 Permission Groups**

- Manage website content
- Manage patients
- Manage leads
- Manage appointments
- Manage doctors
- Manage surveys
- Manage rewards
- Manage media
- Manage reports
- Manage settings

## 28. AI Chat Assistant Module


**28.1 Purpose**

Help visitors get basic guidance and encourage booking.

**28.2 Functions**

- Answer common dental questions
- Suggest relevant service pages
- Collect visitor contact details
- Recommend booking consultation
- Support English and Arabic in future
- Hand off to WhatsApp or staff

**28.3 Important Disclaimer**

AI must not provide final medical diagnosis. It should guide users to professional
consultation.

## 29. WhatsApp AI Bot Module

**29.1 Purpose**

Automate basic communication and reduce staff load.

**29.2 Use Cases**

- Appointment confirmation
- Reminder messages
- Follow-up after treatment
- Lead qualification
- Survey result delivery
- Missed appointment recovery

## 30. Cost Calculator Module

**30.1 Purpose**

Give visitors estimated price ranges and convert them into consultation bookings.

**30.2 Calculator Types**

- Implant cost estimate


- Smile makeover estimate
- Whitening estimate
- Orthodontic estimate

**30.3 Rules**

- Show estimate range only
- Mention final cost depends on doctor consultation
- Collect user info before showing detailed result if desired
- Convert calculator submission into lead

## 31. Smile Simulation AI Module

**31.1 Purpose**

Create an advanced marketing and consultation feature.

**31.2 Concept**

User uploads a smile photo and receives a visual concept preview of possible smile
enhancement.

**31.3 Requirements**

- Upload image
- Add disclaimer
- Generate preview or store for manual review
- Convert to consultation lead
- Save result in patient/lead profile

**31.4 Important Disclaimer**

The simulation is not a medical guarantee and should be used for conceptual
visualization only.

## 32. Reports and Analytics Module

**32.1 Reports**

- Appointments by status
- Leads by source
- Conversion rate


- No-show rate
- Follow-up pending list
- Popular services
- Blog/content performance
- Survey submissions
- Reward points usage

# PART C — DATABASE SCHEMA

# DIRECTION

## 33. Core Database Tables

**33.1 users**

Stores admin, doctors, staff, and system users.

Key fields:

- id
- name
- email
- phone
- password
- user_type
- status
- avatar
- created_at
- updated_at

**33.2 roles**

- id
- name
- guard_name

**33.3 permissions**

- id


- name
- guard_name

**33.4 patients**

- id
- full_name
- phone
- email
- gender
- date_of_birth
- address
- emergency_contact_name
- emergency_contact_phone
- medical_conditions
- allergies
- medications
- dental_history
- preferred_language
- preferred_doctor_id
- source
- status
- notes
- created_at
- updated_at

**33.5 doctors**

- id
- user_id
- full_name
- slug
- title
- specialty
- bio
- education
- certifications
- experience_years
- languages
- profile_image
- video_url
- status


- sort_order
- created_at
- updated_at

**33.6 staff_profiles**

- id
- user_id
- department
- job_title
- bio
- image
- status

**33.7 services**

- id
- category_id
- title
- slug
- short_description
- description
- main_image
- duration_minutes
- price_from
- price_to
- status
- sort_order
- created_at
- updated_at

**33.8 service_categories**

- id
- title
- slug
- description
- image
- status
- sort_order

**33.9 doctor_services**


Pivot table.

- id
- doctor_id
- service_id

**33.10 doctor_schedules**

- id
- doctor_id
- day_of_week
- start_time
- end_time
- is_available

**33.11 appointments**

- id
- patient_id
- doctor_id
- service_id
- appointment_date
- start_time
- end_time
- status
- source
- notes
- confirmation_sent_at
- reminder_sent_at
- created_by
- created_at
- updated_at

**33.12 leads**

- id
- name
- phone
- email
- interested_service_id
- source
- stage


- assigned_to
- notes
- last_contacted_at
- next_follow_up_at
- converted_patient_id
- created_at
- updated_at

**33.13 follow_ups**

- id
- patient_id
- lead_id
- appointment_id
- assigned_to
- type
- due_date
- channel
- status
- notes
- completed_at
- created_at
- updated_at

**33.14 notifications**

- id
- user_id
- type
- title
- message
- data
- read_at
- created_at

**33.15 reward_points**

- id
- patient_id
- points
- type
- description


- related_type
- related_id
- expires_at
- created_at

**33.16 reward_redemptions**

- id
- patient_id
- points_used
- redemption_type
- value
- status
- approved_by
- created_at

**33.17 surveys**

- id
- title
- slug
- description
- type
- status
- created_at
- updated_at

**33.18 survey_questions**

- id
- survey_id
- question_text
- question_type
- options
- score_rules
- is_required
- sort_order

**33.19 survey_submissions**

- id
- survey_id


- patient_id
- lead_id
- name
- phone
- email
- total_score
- result_category
- result_message
- created_at

**33.20 survey_answers**

- id
- submission_id
- question_id
- answer
- score

**33.21 testimonials**

- id
- patient_id
- name
- service_id
- doctor_id
- rating
- testimonial_text
- video_url
- image
- status
- approved_at
- created_at

**33.22 before_after_cases**

- id
- service_id
- doctor_id
- title
- slug
- before_image
- after_image


- case_notes
- treatment_duration
- consent_status
- status
- sort_order
- created_at

**33.23 media_items**

- id
- title
- slug
- type
- description
- thumbnail
- video_url
- category
- status
- published_at
- created_at

**33.24 blog_posts**

- id
- title
- slug
- excerpt
- content
- featured_image
- category_id
- author_id
- language
- seo_title
- meta_description
- schema_data
- status
- published_at
- created_at
- updated_at

**33.25 blog_categories**


- id
- title
- slug
- description
- language
- status

**33.26 blog_tags**

- id
- title
- slug
- language

**33.27 blog_post_tag**

- post_id
- tag_id

**33.28 website_pages**

- id
- title
- slug
- page_type
- content_blocks
- seo_title
- meta_description
- language
- status
- created_at
- updated_at

**33.29 content_blocks**

- id
- page_id
- block_type
- title
- subtitle
- content
- image


- settings
- sort_order
- status

**33.30 calculators**

- id
- title
- slug
- type
- description
- settings
- status

**33.31 calculator_submissions**

- id
- calculator_id
- name
- phone
- email
- answers
- estimated_min
- estimated_max
- lead_id
- created_at

**33.32 ai_conversations**

- id
- visitor_id
- patient_id
- lead_id
- channel
- language
- status
- created_at

**33.33 ai_messages**

- id
- conversation_id


- sender_type
- message
- metadata
- created_at

**33.34 whatsapp_logs**

- id
- patient_id
- lead_id
- appointment_id
- phone
- template_name
- message
- status
- sent_at
- response_data

**33.35 settings**

- id
- key
- value
- group

# PART D — LARAVEL MODULE

# STRUCTURE

## 34. Suggested Laravel Module Organization

Use a modular Laravel structure to keep the system scalable.

Suggested modules:

app/
Modules/
Website/
Services/
Doctors/
Patients/


Leads/
Appointments/
Calendar/
FollowUps/
Rewards/
Surveys/
Testimonials/
BeforeAfter/
MediaCenter/
Blog/
SEO/
AI/
WhatsApp/
Notifications/
Reports/
Settings/

## 35. Module Responsibilities

**35.1 Website Module**

- pages
- content blocks
- menus
- banners
- footer
- homepage settings

**35.2 Services Module**

- service categories
- services
- service details
- doctor-service relationship

**35.3 Doctors Module**

- doctors profiles
- schedules
- specialties
- doctor services

**35.4 Patients Module**

- patient profiles


- medical history
- patient files
- patient notes
- patient timeline

**35.5 Leads Module**

- lead capture
- lead stages
- lead assignment
- conversion to patient

**35.6 Appointments Module**

- booking creation
- availability checking
- statuses
- rescheduling
- cancellations
- no-shows

**35.7 Calendar Module**

- doctor calendars
- reception calendar
- schedule views

**35.8 FollowUps Module**

- tasks
- automation triggers
- missed appointment recovery

**35.9 Rewards Module**

- reward points
- referrals
- redemptions

**35.10 Surveys Module**

- questionnaires


- questions
- scoring
- submissions
- lead conversion

**35.11 Testimonials Module**

- written reviews
- video testimonials
- approval workflow

**35.12 BeforeAfter Module**

- case images
- case notes
- filters
- consent tracking

**35.13 MediaCenter Module**

- videos
- interviews
- reels
- clinic news

**35.14 Blog Module**

- posts
- categories
- tags
- authors
- publishing

**35.15 SEO Module**

- metadata
- sitemap
- schema
- AI SEO suggestions

**35.16 AI Module**


- chat assistant
- content assistant
- SEO assistant
- smile simulation concept
- AI conversation logs

**35.17 WhatsApp Module**

- templates
- message sending
- logs
- appointment reminders

**35.18 Notifications Module**

- dashboard notifications
- email notifications
- reminder jobs

**35.19 Reports Module**

- appointment reports
- lead reports
- patient reports
- marketing reports

**35.20 Settings Module**

- clinic settings
- working hours
- integrations
- branding
- languages

## 36. Important Laravel Services

Suggested service classes:

AppointmentAvailabilityService
BookingService
LeadConversionService
FollowUpAutomationService
RewardPointsService


SurveyScoringService
WhatsAppNotificationService
SEOGeneratorService
AIContentService
AIChatService
SitemapService
PatientTimelineService
MissedAppointmentRecoveryService

## 37. Suggested API Endpoints

**Public APIs**

GET /api/services
GET /api/services/{slug}
GET /api/doctors
GET /api/doctors/{slug}
GET /api/blogs
GET /api/blogs/{slug}
POST /api/bookings
POST /api/contact
POST /api/surveys/{slug}/submit
POST /api/calculators/{slug}/submit
POST /api/ai/chat

**Admin APIs**

GET /api/admin/dashboard
GET /api/admin/patients
POST /api/admin/patients
GET /api/admin/leads
POST /api/admin/leads/{id}/convert
GET /api/admin/appointments
POST /api/admin/appointments
PATCH /api/admin/appointments/{id}/status
GET /api/admin/follow-ups
POST /api/admin/follow-ups
GET /api/admin/rewards
POST /api/admin/rewards/add
GET /api/admin/surveys
POST /api/admin/surveys
GET /api/admin/content/pages
POST /api/admin/content/pages
GET /api/admin/reports/appointments
GET /api/admin/reports/leads

# PART E — NEXT.JS UI SYSTEM


## 38. Front-End Pages

**Public Pages**

/
/about
/services
/services/[slug]
/before-after
/doctors
/doctors/[slug]
/media-center
/blog
/blog/[slug]
/smile-assessment
/contact
/appointment

**Admin UI Pages if Next.js is used for dashboard**

/admin/dashboard
/admin/patients
/admin/patients/[id]
/admin/leads
/admin/appointments
/admin/calendar
/admin/follow-ups
/admin/doctors
/admin/services
/admin/blogs
/admin/surveys
/admin/rewards
/admin/media
/admin/settings

## 39. UI Components

Suggested reusable components:

HeroSection
TrustMetrics
ServiceCard
DoctorCard
BeforeAfterSlider
PatientJourneySteps
BookingForm
AppointmentCalendar
LeadStatusBadge
PatientTimeline
SurveyQuestion


RewardPointsCard
TestimonialCard
MediaCard
BlogCard
CTASection
WhatsAppButton
AIChatWidget
CostCalculatorForm

## 40. UI Design Rules

- mobile-first
- clean blue identity
- strong CTA visibility
- premium cards
- soft shadows
- consistent spacing
- accessible forms
- clear loading states
- empty states for CRM lists
- responsive calendar views

# PART F — 7 - DAY DELIVERY

# ROADMAP

## 41. Assumption

The team already has 70–80% of the structure and previous experience
implemented. Therefore this roadmap focuses on converting the existing
foundation into a polished portfolio product.

## Day 1 — SRS Finalization and Database Setup

- Finalize modules list
- Create migrations for core tables
- Define roles and permissions
- Prepare service categories
- Prepare initial settings


## Day 2 — Website CMS and Services

- Finalize public website pages
- Connect services module
- Connect doctors module
- Add content block structure
- Prepare homepage dynamic sections

## Day 3 — Booking + Calendar Core

- Build booking flow
- Add doctor schedule logic
- Add appointment statuses
- Add admin calendar views
- Add WhatsApp confirmation trigger placeholder

## Day 4 — CRM Core

- Build patients module
- Build leads module
- Build patient timeline
- Build follow-up tasks
- Convert lead to patient

## Day 5 — Surveys + Rewards + Testimonials

- Build survey/questionnaire engine
- Add scoring logic
- Convert survey submission to lead
- Add reward points module
- Add testimonials approval workflow

## Day 6 — AI + SEO + Advanced Modules

- Add AI chat widget placeholder
- Add AI SEO assistant structure
- Add cost calculator
- Add missed appointment recovery workflow
- Add before/after pro management


## Day 7 — Polish + Testing + Portfolio Packaging

- UI/UX polish
- Mobile-first testing
- PWA checks
- SEO metadata checks
- Dashboard cleanup
- Demo data creation
- Prepare sales presentation and portfolio page

# PART G — SUCCESS CRITERIA

## 42. Public Website Success Criteria

The website is successful if:

- It looks premium and medically trustworthy
- It loads fast
- It works perfectly on mobile
- It clearly explains services
- It makes booking easy
- It has strong SEO structure
- It shows doctors, results, and testimonials professionally

## 43. CRM Success Criteria

The CRM is successful if:

- Staff can manage patients easily
- Reception can manage appointments
- Follow-up staff can track tasks
- Doctors can view patient history and notes
- Leads are not lost
- Missed appointments can be recovered
- WhatsApp reminders can be triggered

## 44. Business Success Criteria


The product is successful if it can be sold as:

**A premium custom dental website and clinic management system starting
from 2500–3500 USD, with yearly support and maintenance starting from 500
USD.**

## 45. Final Recommendation

The product should be packaged as a high-value custom system, not as a cheap
website. The strongest selling points are:

- Premium dental website
- CRM for patients and leads
- Smart booking with doctor availability
- WhatsApp confirmation and reminders
- Follow-up automation
- Surveys and questionnaires
- Reward points
- Before/after results
- AI chat and AI SEO support
- Mobile-first PWA experience

This combination creates a strong portfolio product that can compete with ordinary
dental website agencies and offer a much higher value to clinics.


