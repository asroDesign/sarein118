<template>
    <div>
        <nav class="sidebar-wrapper bg-gray-800" id="sidebar">
            <div class="sidebar-content">
                <!-- Start Sidebar Header -->
                <div class="sidebar-header">
                    <div class="user-pic">
                        <img id="user-avatar" class="img-responsive img-rounded"
                             :src="$page.props.user.profile_photo_url"
                             alt="User picture">
                    </div>
                    <div class="user-info">
                        <Link :href="route('user.profile.show')">
                          <span class="user-name">
                            <strong>{{$page.props.user.name}}</strong>
                          </span>
                        </Link>
<!--                        <span class="user-role">{{$page.user.levelText}}</span>-->
                        <span class="user-status">
                            <i class="material-icons">lens</i>
                            <span>Online</span>
                          </span>
                    </div>
                </div>
                <!-- End Sidebar Header -->
                <!-- Start Sidebar Search -->
                <!--            <div class="sidebar-search">-->
                <!--                <div>-->
                <!--                    <div class="input-group">-->
                <!--                        <input type="text" class="form-control search-menu" placeholder="جستجو...">-->
                <!--                        <div class="input-group-append">-->
                <!--                                  <span class="input-group-text">-->
                <!--                                    <i class="fa fa-search" aria-hidden="true"></i>-->
                <!--                                  </span>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                </div>-->
                <!--            </div>-->
                <!-- End Sidebar Search -->
                <!-- Start Sidebar Menu -->
                <div class="sidebar-menu">
                    <ul>
                        <li>
                            <Link :href="route('dashboard.main')">
                                <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">dashboard</i>
                                داشبورد
                            </Link>
                        </li>
                        <template v-if="$page.props.user">
                            <li class="header-menu">
                                <span>مدیریت کاربران</span>
                            </li>
                            <li class="submenu">
                                <ul class="sidebar-submenu">
                                    <li class="sidebar-dropdown">
                                        <Link :href="route('dashboard.users.list')">
                                            <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">assignment_ind</i>
                                            لیست کاربران
                                        </Link>
                                    </li>
                                    <li  class="sidebar-dropdown">
                                        <Link :href="route('dashboard.users.create')">
                                            <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">assignment_ind</i>
                                            ثبت کاربر جدید
                                            <!--                                        <span class="badge badge-pill badge-warning">New</span>-->
                                        </Link>
                                    </li>
                                    <li  class="sidebar-dropdown">
                                        <Link :href="route('dashboard.sms.list')">
                                            <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">contact_mail</i>
                                            ارسال پیام انبوه
                                        </Link>
                                    </li>
                                </ul>
                            </li>
                        </template>
                        <template v-if="$page.props.user">
                            <li>
                                <Link class="flex" :href="route('dashboard.tickets.list')">
                                    <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">support_agent</i>
                                    مدیریت تیکت ها
                                    <div class="w-6 h-6 py-1 px-2 inline-flex rounded-full bg-green-100 text-green-800 flex items-center justify-center">{{ticket_count}}</div>
                                </Link>
                            </li>
                        </template>
                        <template v-if="$page.props.user">
                            <li class="header-menu">
                                <span>مدیریت مجله</span>
                            </li>
                            <li class="submenu">
                                <ul class="sidebar-submenu">
                                    <li class="sidebar-dropdown">
                                        <Link :href="route('dashboard.blogs.category.list')">
                                            <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">feed</i>
                                            مدیر دسته بندی
                                        </Link>
                                    </li>
                                    <li class="sidebar-dropdown">
                                        <Link :href="route('dashboard.blogs.list')">
                                            <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">newspaper</i>
                                            مدیر محتوا
                                        </Link>
                                    </li>
                                </ul>
                            </li>
                        </template>
                        <template v-if="$page.props.user" >
                            <li
                                class="sidebar-dropdown">
                                <Link :href="route('dashboard.faq.category.list')">
                                    <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">quiz</i>
                                    لیست دسته بندی پرسش متداول
                                </Link>
                            </li>
                            <li
                                class="sidebar-dropdown">
                                <Link :href="route('dashboard.faq.question.list')">
                                    <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">help_outline</i>
                                    لیست پرسش متداول
                                </Link>
                            </li>
                        </template>
                        <template v-if="$page.props.user">
                            <li class="header-menu">
                                <span>مدیریت فرم ها</span>
                            </li>
                            <li
                                class="sidebar-dropdown">
                                <Link :href="route('dashboard.forms.list')">
                                    <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">fact_check</i>
                                    لیست اپشن ها
                                </Link>
                            </li>
                        </template>
                        <template v-if="$page.props.user">
                            <li class="header-menu">
                                <span>مدیریت دسته بندی ها و نوع آگهی</span>
                            </li>
                            <li>
                                <Link :href="route('dashboard.categories.list')">
                                    <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">category</i>
                                    لیست دسته بندی ها
                                </Link>
                            </li>
                            <li>
                                <Link :href="route('dashboard.types.list')">
                                    <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">addchart</i>
                                    لیست نوع آگهی ها
                                </Link>
                            </li>
                        </template>
                        <template v-if="$page.props.user">
                            <li>
                                <Link :href="route('dashboard.properties.index')">
                                    <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">vertical_split</i>
                                    ثبت ویژگی های آگهی
                                </Link>
                            </li>
                        </template>
                        <template v-if="$page.props.user">
                            <li class="header-menu">
                                <span>لیست آگهی ها </span>
                            </li>
                            <li>
                                <Link :href="route('dashboard.ads.list')">
                                    <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">settings</i>
                                    ثبت آگهی
                                </Link>
                            </li>
                        </template>
                        <template
                            v-if="$page.props.user.is_admin==1">
                            <li class="header-menu">
                                <span>تنظیمات</span>
                            </li>
                            <li>
                                <Link :href="route('dashboard.settings.main_list')">
                                    <i class="material-icons h-5 w-5 text-center text-xl leading-5 align-middle">people</i>
                                    تنظیمات سامانه
                                </Link>
                            </li>
                        </template>
                    </ul>
                </div>
                <!-- End Sidebar Menu -->
            </div>
            <!-- Start Sidebar Footer -->
        </nav>
    </div>

</template>

<script>
import { Link } from '@inertiajs/inertia-vue3'
    export default {
        name: "Sidebar",
        props: ['user'],
        components:{Link},
        data() {
            return {
                ticket_count:null,
            }
        },
        mounted() {
            this.check_ticket()
        },
        methods: {
            check_ticket(){
                axios.get(route('dashboard.tickets.getNewTicketCount')).then(response=>{
                    console.log(response)
                    this.ticket_count=response.data
                })
            },
        }
    }
</script>

<style scoped lang="scss">
    /*.page-wrapper .sidebar-wrapper,*/
    /*.sidebar-wrapper .sidebar-brand > a,*/
    /*.sidebar-wrapper .sidebar-dropdown > a:after,*/
    /*.sidebar-wrapper .sidebar-menu .sidebar-dropdown .sidebar-submenu li a:before,*/
    /*.sidebar-wrapper ul li a i,*/
    /*.page-wrapper .page-content,*/
    /*.sidebar-wrapper .sidebar-search input.search-menu,*/
    /*.sidebar-wrapper .sidebar-search .input-group-text,*/
    /*.sidebar-wrapper .sidebar-menu ul li a,*/
    /*#show-sidebar,*/
    /*#close-sidebar {*/
    /*    -webkit-transition: all 0.3s ease;*/
    /*    -moz-transition: all 0.3s ease;*/
    /*    -ms-transition: all 0.3s ease;*/
    /*    -o-transition: all 0.3s ease;*/
    /*    transition: all 0.3s ease;*/
    /*}*/

    #sidebar {
        /*background-color: #31353d;*/
    }

    .sidebar-content {
        max-height: calc(100% - 30px);
        overflow-y: auto;
        position: relative;

    }
    .sidebar-brand {
        cursor: pointer;
        font-size: 20px;

        .sidebar-wrapper {
            padding: 10px 20px;
            display: flex;
            align-items: center;
        }

        .sidebar-wrapper {
            text-transform: uppercase;
            font-weight: bold;
            flex-grow: 1;
        }

        .sidebar-wrapper > a {
            color: #818896;
            text-transform: uppercase;
            font-weight: bold;
            flex-grow: 1;
        }

    }

    #close-sidebar {
        color: #bdbdbd;
        cursor: pointer;
        font-size: 20px;
    }

    .sidebar-header {
        border-top: 1px solid #3a3f48;
    }

    .sidebar-content .sidebar-header {
        padding: 20px;
        overflow: hidden;
    }

    .sidebar-wrapper {

        .sidebar-header {

            .user-pic {
                float: right;
                width: 60px;
                padding: 2px;
                border-radius: 12px;
                margin-left: 15px;
                overflow: hidden;

                img {
                    object-fit: cover;
                    height: 100%;
                    width: 100%;
                }

            }

            .user-info {
                color: #b8bfce;

                > span {
                    display: block;
                }

                .user-role {
                    color: #818896;
                    font-size: 12px;
                }

                .user-status {
                    font-size: 11px;
                    margin-top: 4px;

                    i {
                        font-size: 8px;
                        margin-right: 4px;
                        color: #5cb85c;
                    }

                }
            }
        }

        /* End Sidebar header */
        .sidebar-search {
            border-top: 1px solid #3a3f48;

            > div {
                padding: 10px 20px;
            }

            input.search-menu {
                background: #3a3f48;
                color: #818896;
                border-color: transparent;
                box-shadow: none;
            }

            .input-group-text {
                background: #3a3f48;
                color: #818896;
                border-color: transparent;
                box-shadow: none;
            }

        }

        /*End Sidebar Search */
        .sidebar-menu {
            border-top: 1px solid #3a3f48;
            padding-bottom: 10px;

            .header-menu {

                span {
                    color: white;
                    font-weight: bold;
                    font-size: 14px;
                    padding: 15px 20px 5px 20px;
                    display: inline-block;
                    cursor: pointer
                }

            }

            ul {

                li {

                    a {
                        color: white;
                        display: inline-block;
                        width: 100%;
                        text-decoration: none;
                        position: relative;
                        padding: 8px 10px 8px 30px;
                        transition: all 0.3s ease;

                        i {
                            transition: all 0.3s ease;
                        }

                        span.badge {
                            float: left;
                            margin-top: 8px;
                        }

                    }
                }

                li:not(.submenu):hover {

                    a {
                        color: white;

                        i {
                            color: #16c7ff;
                            text-shadow: 0 0 10px rgba(22, 199, 255, 0.5);
                        }

                    }
                }
            }

            .sidebar-dropdown {

                div {
                    background: #3a3f48;
                }

            }

            .sidebar-submenu {

                ul {
                    padding: 5px 0;
                }

                li {
                    padding-left: 25px;
                    font-size: 13px;

                    a {

                        .badge {
                            float: left;
                            margin-top: 0;
                        }

                    }
                }
            }
        }

        ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        /* End Sidebar Menu */
    }

    .sidebar-footer {
        background: #3a3f48;
        box-shadow: 0px -1px 5px #282c33;
        border-top: 1px solid #464a52;
        position: absolute;
        width: 96%;
        bottom: 0;
        right: 0;
        display: flex;

        > a {
            color: #818896;
            flex-grow: 1;
            text-align: center;
            height: 30px;
            line-height: 30px;
            position: relative;

            :first-child {
                border-left: none;
            }

            .notification {
                position: absolute;
                top: 0;
            }

        }

        > a:hover {

            i {
                color: #b8bfce;
            }

        }
    }

    .input-group > .form-control:not(:last-child) {
        border-radius: 0 3px 3px 0;
    }

    .input-group > .input-group-append > .input-group-text {
        border-radius: 3px 0 0 3px;
    }

    .input-group > .input-group-append:not(:last-child) > .input-group-text {
        border-radius: 0 3px 3px 0;
    }
</style>
