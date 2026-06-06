@if (setting('e_books_module_status'))
    <!-- Ebooks -->
    <li class=" nav-item"><a class="" href="#">
            <i class="fas fa-book"></i>
            <span class="menu-title text-truncate" data-i18n="Invoice">{{ trans('words.e-books') }}</span></a>
        <ul class="menu-content first-sub">

            @canany(['read_e_books_countries', 'create_e_books_countries', 'update_e_books_countries', 'delete_e_books_countries'])
                <li>
                    <a class="{{ request()->route()->named('e-books.countries.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.countries.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/countries.plural')}}</span></a>
                </li>
            @endcanany

            @canany(['read_e_books_cities', 'create_e_books_cities', 'update_e_books_cities', 'delete_e_books_cities'])
                <li>
                    <a class="{{ request()->route()->named('e-books.cities.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.cities.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/cities.plural')}}</span></a>
                </li>
            @endcanany

            @canany(['read_e_books_levels', 'create_e_books_levels', 'update_e_books_levels', 'delete_e_books_levels'])
                <li>
                    <a class="{{ request()->route()->named('e-books.levels.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.levels.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/levels.plural')}}</span></a>
                </li>
            @endcanany

            @canany(['read_e_books_semesters', 'create_e_books_semesters', 'update_e_books_semesters', 'delete_e_books_semesters'])
                <li>
                    <a class="{{ request()->route()->named('e-books.semesters.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.semesters.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/semesters.plural')}}</span></a>
                </li>
            @endcanany
            @canany(['read_e_books_schools', 'create_e_books_schools', 'update_e_books_schools', 'delete_e_books_schools'])
                <li>
                    <a class="{{ request()->route()->named('e-books.schools.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.schools.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/schools.plural')}}</span></a>
                </li>
            @endcanany
            @canany(['read_e_books_school_classes', 'create_e_books_school_classes', 'update_e_books_school_classes', 'delete_e_books_school_classes'])
                <li>
                    <a class="{{ request()->route()->named('e-books.school_classes.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.school_classes.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/school_classes.plural')}}</span></a>
                </li>
            @endcanany
            @canany(['read_e_books_school_privacies', 'create_e_books_school_privacies', 'update_e_books_school_privacies', 'delete_e_books_school_privacies'])
                <li>
                    <a class="{{ request()->route()->named('e-books.school_privacies.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.school_privacies.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate"
                            data-i18n="List">{{trans('EBook/school_privacies.plural')}}</span></a>
                </li>
            @endcanany

            @canany(['read_e_books_books', 'create_e_books_books', 'update_e_books_books', 'delete_e_books_books'])
                <li>
                    <a class="{{ request()->route()->named('e-books.books.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.books.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/books.plural')}}</span></a>
                </li>
            @endcanany
            @canany(['read_e_books_question_categories', 'create_e_books_question_categories', 'update_e_books_lquestion_categories', 'delete_e_books_question_categories'])
                <li>
                    <a class="{{ request()->route()->named('e-books.question_categories.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.question_categories.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate"
                            data-i18n="List">{{trans('EBook/question_categories.plural')}}</span></a>
                </li>
            @endcanany
            @canany(['read_e_books_quizzes', 'create_e_books_quizzes', 'update_e_books_quizzes', 'delete_e_books_quizzes'])
                <li>
                    <a class="{{ request()->route()->named('e-books.quizzes.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.quizzes.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/quizzes.plural')}}</span></a>
                </li>
            @endcanany

            @canany(['read_e_books_skills', 'create_e_books_skills', 'update_e_books_skills', 'delete_e_books_skills'])
                <li>
                    <a class="{{ request()->route()->named('e-books.skills.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.skills.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/skills.plural')}}</span></a>
                </li>
            @endcanany
            @canany(['read_e_books_teachers', 'create_e_books_teachers', 'update_e_books_teachers', 'delete_e_books_teachers'])
                <li>
                    <a class="{{ request()->route()->named('e-books.teachers.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.teachers.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/teachers.plural')}}</span></a>
                </li>
            @endcanany
            @canany(['read_e_books_parents', 'create_e_books_parents', 'update_e_books_parents', 'delete_e_books_parents'])
                <li>
                    <a class="{{ request()->route()->named('e-books.parents.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.parents.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/parents.plural')}}</span></a>
                </li>
            @endcanany
            @canany(['read_e_books_students', 'create_e_books_students', 'update_e_books_students', 'delete_e_books_students'])
                <li>
                    <a class="{{ request()->route()->named('e-books.students.index') ? 'active-route' : '' }} d-flex align-items-center"
                        href="{{ route('e-books.students.index') }}"><i class="fi fi-rr-boxes"></i><span
                            class="menu-item text-truncate" data-i18n="List">{{trans('EBook/students.plural')}}</span></a>
                </li>
            @endcanany

            {{-- @canany(['read_e_books_units', 'create_e_books_units', 'update_e_books_units', 'delete_e_books_units'])--}}
            {{-- <li>--}}
                {{-- <a
                    class="{{ request()->route()->named('e-books.units.index')? 'active-route': '' }} d-flex align-items-center"
                    --}} {{-- href="{{ route('e-books.units.index') }}"><i class="fi fi-rr-boxes"></i><span--}} {{--
                        class="menu-item text-truncate" data-i18n="List">{{trans('EBook/units.plural')}}</span></a>--}}
                {{-- </li>--}}
            {{-- @endcanany--}}
            {{-- @canany(['read_e_books_lessons', 'create_e_books_lessons', 'update_e_books_lessons',
            'delete_e_books_lessons'])--}}
            {{-- <li>--}}
                {{-- <a
                    class="{{ request()->route()->named('e-books.lessons.index')? 'active-route': '' }} d-flex align-items-center"
                    --}} {{-- href="{{ route('e-books.lessons.index') }}"><i class="fi fi-rr-boxes"></i><span--}} {{--
                        class="menu-item text-truncate" data-i18n="List">{{trans('EBook/lessons.plural')}}</span></a>--}}
                {{-- </li>--}}
            {{-- @endcanany--}}
            {{-- @canany(['read_e_books_book_pages', 'create_e_books_book_pages', 'update_e_books_book_pages',
            'delete_e_books_book_pages'])--}}
            {{-- <li>--}}
                {{-- <a
                    class="{{ request()->route()->named('e-books.book_pages.index')? 'active-route': '' }} d-flex align-items-center"
                    --}} {{-- href="{{ route('e-books.book_pages.index') }}"><i class="fi fi-rr-boxes"></i><span--}} {{--
                        class="menu-item text-truncate" data-i18n="List">{{trans('EBook/book_pages.plural')}}</span></a>--}}
                {{-- </li>--}}
            {{-- @endcanany--}}


        </ul>
    </li>
    <!-- end of Ebooks -->
@endif