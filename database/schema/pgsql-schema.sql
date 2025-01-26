--
-- PostgreSQL database dump
--

-- Dumped from database version 16.6 (Postgres.app)
-- Dumped by pg_dump version 16.6 (Postgres.app)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: artistic_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.artistic_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT artistic_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT artistic_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT artistic_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT artistic_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: artistic_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.artistic_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.artistic_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: basic_service_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.basic_service_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT basic_service_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT basic_service_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT basic_service_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT basic_service_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: basic_service_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.basic_service_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.basic_service_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: business_detail_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.business_detail_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT business_detail_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT business_detail_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT business_detail_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT business_detail_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: business_detail_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.business_detail_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.business_detail_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: business_system_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.business_system_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT business_system_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT business_system_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT business_system_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT business_system_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: business_system_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.business_system_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.business_system_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: career_interest_test_results; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.career_interest_test_results (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    purchased_test_user_id bigint,
    name character varying(255),
    age character varying(255),
    gender character varying(255),
    education character varying(255),
    normative_profile jsonb,
    ipsative_profile jsonb,
    dimension_profile jsonb,
    validity_of_answer character varying(255),
    consistency_of_answer character varying(255),
    status character varying(255) DEFAULT 'not_published'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    participant_purchased_tests_id bigint,
    CONSTRAINT career_interest_test_results_status_check CHECK (((status)::text = ANY ((ARRAY['not_published'::character varying, 'published'::character varying, 'live'::character varying])::text[])))
);


--
-- Name: career_interest_test_results_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.career_interest_test_results ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.career_interest_test_results_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: companies; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.companies (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    pic_name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    password character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    sector character varying(255) NOT NULL,
    occupation character varying(255) NOT NULL,
    address text,
    province character varying(255),
    city character varying(255),
    postal_code character varying(5),
    phone_number character varying(20),
    status character varying(20) DEFAULT '0'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    thumbnail text,
    code character varying(255)
);


--
-- Name: companies_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.companies ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.companies_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: company_project_assignments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.company_project_assignments (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    company_id bigint,
    project_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'psychologyuiteams@mail.com'::character varying NOT NULL,
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: company_project_assignments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.company_project_assignments ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.company_project_assignments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: company_purchased_tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.company_purchased_tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    company_id bigint,
    purchased_test_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    start_date timestamp(0) without time zone,
    end_date timestamp(0) without time zone,
    subtests jsonb,
    voucher_status character varying(255),
    voucher_code character varying(255),
    CONSTRAINT company_purchased_tests_voucher_status_check CHECK (((voucher_status)::text = ANY ((ARRAY['active'::character varying, 'redeemed'::character varying, 'not_redeemed'::character varying, 'expired'::character varying])::text[])))
);


--
-- Name: company_purchased_tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.company_purchased_tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.company_purchased_tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: company_scheduled_tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.company_scheduled_tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    company_id bigint,
    scheduled_test_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'psychologyuiteams@mail.com'::character varying NOT NULL,
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    is_favorite boolean DEFAULT false NOT NULL
);


--
-- Name: company_scheduled_tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.company_scheduled_tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.company_scheduled_tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: company_test_packages; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.company_test_packages (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    company_id bigint,
    package_test_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    is_favorite boolean DEFAULT false NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: company_test_packages_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.company_test_packages ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.company_test_packages_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: composite_scores; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.composite_scores (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ar_raw integer NOT NULL,
    ar_percentile integer NOT NULL,
    ar_std_error numeric(10,4) NOT NULL,
    ar_standard_score numeric(10,4) NOT NULL,
    ar_t_score numeric(8,2) NOT NULL,
    ar_category character varying(255) NOT NULL,
    bd_raw integer NOT NULL,
    bd_percentile integer NOT NULL,
    bd_std_error numeric(10,4) NOT NULL,
    bd_standard_score numeric(10,4) NOT NULL,
    bd_t_score numeric(8,2) NOT NULL,
    bd_category character varying(255) NOT NULL,
    bv_raw integer NOT NULL,
    bv_percentile integer NOT NULL,
    bv_std_error numeric(10,4) NOT NULL,
    bv_standard_score numeric(10,4) NOT NULL,
    bv_t_score numeric(8,2) NOT NULL,
    bv_category character varying(255) NOT NULL,
    by_raw integer NOT NULL,
    by_percentile integer NOT NULL,
    by_std_error numeric(10,4) NOT NULL,
    by_standard_score numeric(10,4) NOT NULL,
    by_t_score numeric(8,2) NOT NULL,
    by_category character varying(255) NOT NULL,
    cr_raw integer NOT NULL,
    cr_percentile integer NOT NULL,
    cr_std_error numeric(10,4) NOT NULL,
    cr_standard_score numeric(10,4) NOT NULL,
    cr_t_score numeric(8,2) NOT NULL,
    cr_category character varying(255) NOT NULL,
    dp_raw integer NOT NULL,
    dp_percentile integer NOT NULL,
    dp_std_error numeric(10,4) NOT NULL,
    dp_standard_score numeric(10,4) NOT NULL,
    dp_t_score numeric(8,2) NOT NULL,
    dp_category character varying(255) NOT NULL,
    fa_raw integer NOT NULL,
    fa_percentile integer NOT NULL,
    fa_std_error numeric(10,4) NOT NULL,
    fa_standard_score numeric(10,4) NOT NULL,
    fa_t_score numeric(8,2) NOT NULL,
    fa_category character varying(255) NOT NULL,
    hl_raw integer NOT NULL,
    hl_percentile integer NOT NULL,
    hl_std_error numeric(10,4) NOT NULL,
    hl_standard_score numeric(10,4) NOT NULL,
    hl_t_score numeric(8,2) NOT NULL,
    hl_category character varying(255) NOT NULL,
    if_raw integer NOT NULL,
    if_percentile integer NOT NULL,
    if_std_error numeric(10,4) NOT NULL,
    if_standard_score numeric(10,4) NOT NULL,
    if_t_score numeric(8,2) NOT NULL,
    if_category character varying(255) NOT NULL,
    mc_raw integer NOT NULL,
    mc_percentile integer NOT NULL,
    mc_std_error numeric(10,4) NOT NULL,
    mc_standard_score numeric(10,4) NOT NULL,
    mc_t_score numeric(8,2) NOT NULL,
    mc_category character varying(255) NOT NULL,
    mn_raw integer NOT NULL,
    mn_percentile integer NOT NULL,
    mn_std_error numeric(10,4) NOT NULL,
    mn_standard_score numeric(10,4) NOT NULL,
    mn_t_score numeric(8,2) NOT NULL,
    mn_category character varying(255) NOT NULL,
    mw_raw integer NOT NULL,
    mw_percentile integer NOT NULL,
    mw_std_error numeric(10,4) NOT NULL,
    mw_standard_score numeric(10,4) NOT NULL,
    mw_t_score numeric(8,2) NOT NULL,
    mw_category character varying(255) NOT NULL,
    no_raw integer NOT NULL,
    no_percentile integer NOT NULL,
    no_std_error numeric(10,4) NOT NULL,
    no_standard_score numeric(10,4) NOT NULL,
    no_t_score numeric(8,2) NOT NULL,
    no_category character varying(255) NOT NULL,
    ps_raw integer NOT NULL,
    ps_percentile integer NOT NULL,
    ps_std_error numeric(10,4) NOT NULL,
    ps_standard_score numeric(10,4) NOT NULL,
    ps_t_score numeric(8,2) NOT NULL,
    ps_category character varying(255) NOT NULL,
    qc_raw integer NOT NULL,
    qc_percentile integer NOT NULL,
    qc_std_error numeric(10,4) NOT NULL,
    qc_standard_score numeric(10,4) NOT NULL,
    qc_t_score numeric(8,2) NOT NULL,
    qc_category character varying(255) NOT NULL,
    sc_raw integer NOT NULL,
    sc_percentile integer NOT NULL,
    sc_std_error numeric(10,4) NOT NULL,
    sc_standard_score numeric(10,4) NOT NULL,
    sc_t_score numeric(8,2) NOT NULL,
    sc_category character varying(255) NOT NULL,
    sf_raw integer NOT NULL,
    sf_percentile integer NOT NULL,
    sf_std_error numeric(10,4) NOT NULL,
    sf_standard_score numeric(10,4) NOT NULL,
    sf_t_score numeric(8,2) NOT NULL,
    sf_category character varying(255) NOT NULL,
    ss_raw integer NOT NULL,
    ss_percentile integer NOT NULL,
    ss_std_error numeric(10,4) NOT NULL,
    ss_standard_score numeric(10,4) NOT NULL,
    ss_t_score numeric(8,2) NOT NULL,
    ss_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT composite_scores_ar_category_check CHECK (((ar_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_bd_category_check CHECK (((bd_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_bv_category_check CHECK (((bv_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_by_category_check CHECK (((by_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_cr_category_check CHECK (((cr_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_dp_category_check CHECK (((dp_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_fa_category_check CHECK (((fa_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT composite_scores_hl_category_check CHECK (((hl_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_if_category_check CHECK (((if_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_mc_category_check CHECK (((mc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_mn_category_check CHECK (((mn_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_mw_category_check CHECK (((mw_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_no_category_check CHECK (((no_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_ps_category_check CHECK (((ps_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_qc_category_check CHECK (((qc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_sc_category_check CHECK (((sc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_sf_category_check CHECK (((sf_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT composite_scores_ss_category_check CHECK (((ss_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: composite_scores_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.composite_scores ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.composite_scores_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: construction_repair_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.construction_repair_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT construction_repair_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT construction_repair_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT construction_repair_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT construction_repair_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: construction_repair_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.construction_repair_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.construction_repair_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: data_processing_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.data_processing_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT data_processing_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT data_processing_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT data_processing_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT data_processing_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: data_processing_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.data_processing_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.data_processing_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: financial_analysis_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.financial_analysis_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT financial_analysis_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT financial_analysis_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT financial_analysis_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT financial_analysis_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: financial_analysis_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.financial_analysis_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.financial_analysis_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: helping_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.helping_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT helping_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT helping_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT helping_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT helping_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: helping_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.helping_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.helping_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: induction_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.induction_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    age integer NOT NULL,
    raw integer NOT NULL,
    measure numeric(8,2) NOT NULL,
    std_error numeric(8,2) NOT NULL,
    percentile integer NOT NULL,
    standard_scores numeric(30,20) NOT NULL,
    scores numeric(30,20) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: induction_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.induction_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.induction_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: influence_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.influence_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT influence_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT influence_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT influence_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT influence_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: influence_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.influence_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.influence_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: intelligence_categories; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.intelligence_categories (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    min_score integer NOT NULL,
    max_score integer NOT NULL,
    category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: intelligence_categories_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.intelligence_categories ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.intelligence_categories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: intelligence_interpretations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.intelligence_interpretations (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    subtest_name character varying(255) NOT NULL,
    description text NOT NULL,
    low_score_interpretation text NOT NULL,
    high_score_interpretation text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: intelligence_interpretations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.intelligence_interpretations ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.intelligence_interpretations_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: intelligence_test_results; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.intelligence_test_results (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    purchased_test_user_id bigint,
    total_score integer,
    status character varying(255) DEFAULT 'not_published'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    interpretation character varying(255),
    interpretation_details text,
    participant_purchased_tests_id bigint,
    CONSTRAINT intelligence_test_results_status_check CHECK (((status)::text = ANY ((ARRAY['not_published'::character varying, 'published'::character varying, 'live'::character varying])::text[])))
);


--
-- Name: intelligence_test_results_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.intelligence_test_results ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.intelligence_test_results_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: interest_career_dimensions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.interest_career_dimensions (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: interest_career_dimensions_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.interest_career_dimensions ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.interest_career_dimensions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: interest_career_scales; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.interest_career_scales (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    interest_career_dimension_id bigint,
    code text NOT NULL,
    name text NOT NULL,
    definition text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: interest_career_scales_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.interest_career_scales ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.interest_career_scales_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: invoice_purchased_tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.invoice_purchased_tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    purchased_test_id bigint,
    invoice_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: invoice_purchased_tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.invoice_purchased_tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.invoice_purchased_tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: invoice_test_payments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.invoice_test_payments (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    invoice_id bigint,
    test_payment_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: invoice_test_payments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.invoice_test_payments ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.invoice_test_payments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: invoices; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.invoices (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    transaction_number text,
    expired_at timestamp(0) with time zone NOT NULL,
    due_date timestamp(0) with time zone NOT NULL,
    active_date timestamp(0) with time zone NOT NULL,
    amount numeric(30,20),
    description text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    status character varying(255),
    transaction_code text,
    type character varying(255) DEFAULT 'online'::character varying NOT NULL,
    payment_method character varying(255),
    virtual_account character varying(255),
    bill_id text,
    batch_id character varying(255),
    CONSTRAINT invoices_status_check CHECK (((status)::text = ANY ((ARRAY['provisioned'::character varying, 'expired'::character varying, 'deleted'::character varying, 'paid'::character varying])::text[]))),
    CONSTRAINT invoices_type_check CHECK (((type)::text = ANY ((ARRAY['online'::character varying, 'offline'::character varying])::text[])))
);


--
-- Name: invoices_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.invoices_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: invoices_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.invoices_id_seq OWNED BY public.invoices.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: literatures; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.literatures (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    title character varying(255) NOT NULL,
    content text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    code text,
    deleted_at timestamp(0) without time zone
);


--
-- Name: literatures_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.literatures ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.literatures_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: managing_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.managing_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT managing_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT managing_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT managing_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT managing_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: managing_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.managing_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.managing_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: manual_work_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.manual_work_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT manual_work_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT manual_work_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT manual_work_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT manual_work_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: manual_work_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.manual_work_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.manual_work_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: measuring_instrument_questions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.measuring_instrument_questions (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    measuring_instrument_id bigint,
    question_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'psychologyuiteams@mail.com'::character varying NOT NULL,
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: measuring_instrument_questions_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.measuring_instrument_questions ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.measuring_instrument_questions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: measuring_instrument_subtests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.measuring_instrument_subtests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    measuring_instrument_id bigint,
    subtest_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'psychologyuiteams@mail.com'::character varying NOT NULL,
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: measuring_instrument_subtests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.measuring_instrument_subtests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.measuring_instrument_subtests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: measuring_instruments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.measuring_instruments (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    question_category_id bigint,
    code text NOT NULL,
    name text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'psychologyuiteams@mail.com'::character varying NOT NULL,
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    status character varying(255) DEFAULT 'Completed'::character varying NOT NULL,
    CONSTRAINT measuring_instruments_status_check CHECK (((status)::text = ANY (ARRAY[('Draft'::character varying)::text, ('Completed'::character varying)::text])))
);


--
-- Name: measuring_instruments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.measuring_instruments ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.measuring_instruments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: mechanical_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.mechanical_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT mechanical_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT mechanical_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT mechanical_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT mechanical_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: mechanical_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.mechanical_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.mechanical_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: model_has_permissions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.model_has_permissions (
    permission_id bigint NOT NULL,
    model_type character varying(255) NOT NULL,
    model_id bigint NOT NULL
);


--
-- Name: model_has_roles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.model_has_roles (
    role_id bigint NOT NULL,
    model_type character varying(255) NOT NULL,
    model_id bigint NOT NULL
);


--
-- Name: nature_outdoor_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.nature_outdoor_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT nature_outdoor_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT nature_outdoor_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT nature_outdoor_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT nature_outdoor_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: nature_outdoor_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.nature_outdoor_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.nature_outdoor_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: package_test_users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.package_test_users (
    id bigint NOT NULL,
    package_test_id bigint,
    user_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    is_favorite boolean DEFAULT false NOT NULL,
    duration integer,
    deleted_at timestamp(0) without time zone,
    app_id character varying(15) NOT NULL
);


--
-- Name: package_test_users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.package_test_users ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.package_test_users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: participant_purchased_tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.participant_purchased_tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    participant_test_id bigint,
    company_id bigint,
    purchased_test_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    start_date timestamp(0) without time zone,
    end_date timestamp(0) without time zone,
    subtests jsonb,
    status character varying(255) DEFAULT 'available on condition'::character varying,
    actual_start_date timestamp(0) without time zone,
    actual_end_date timestamp(0) without time zone,
    voucher_status character varying(255),
    voucher_code character varying(255),
    CONSTRAINT participant_purchased_tests_status_check CHECK (((status)::text = ANY ((ARRAY['available on condition'::character varying, 'available'::character varying, 'expired'::character varying, 'done'::character varying])::text[]))),
    CONSTRAINT participant_purchased_tests_voucher_status_check CHECK (((voucher_status)::text = ANY ((ARRAY['active'::character varying, 'redeemed'::character varying, 'not_redeemed'::character varying, 'expired'::character varying])::text[])))
);


--
-- Name: participant_purchased_tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.participant_purchased_tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.participant_purchased_tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: participant_tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.participant_tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    birthdate timestamp(0) without time zone,
    birthplace character varying(255),
    gender character varying(255),
    address text,
    province character varying(255),
    city character varying(255),
    education character varying(255),
    major character varying(255),
    phone_number character varying(20),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    CONSTRAINT participant_tests_gender_check CHECK (((gender)::text = ANY ((ARRAY['pria'::character varying, 'wanita'::character varying])::text[])))
);


--
-- Name: participant_tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.participant_tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.participant_tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: payment_purchased_tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.payment_purchased_tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    purchased_test_id bigint,
    test_payment_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: payment_purchased_tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.payment_purchased_tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.payment_purchased_tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: perceptual_speed_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.perceptual_speed_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    age integer NOT NULL,
    raw integer NOT NULL,
    measure numeric(8,2) NOT NULL,
    std_error numeric(8,2) NOT NULL,
    percentile integer NOT NULL,
    standard_scores numeric(30,20) NOT NULL,
    scores numeric(30,20) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: perceptual_speed_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.perceptual_speed_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.perceptual_speed_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: permissions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.permissions (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    guard_name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: permissions_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.permissions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: permissions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.permissions_id_seq OWNED BY public.permissions.id;


--
-- Name: personal_service_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.personal_service_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT personal_service_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT personal_service_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT personal_service_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT personal_service_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: personal_service_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.personal_service_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.personal_service_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: project_scheduled_test_assignments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.project_scheduled_test_assignments (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    project_id bigint,
    scheduled_test_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'psychologyuiteams@mail.com'::character varying NOT NULL,
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: project_scheduled_test_assignments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.project_scheduled_test_assignments ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.project_scheduled_test_assignments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: project_user_assignments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.project_user_assignments (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    user_id bigint,
    project_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    role_permission jsonb
);


--
-- Name: project_user_assignments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.project_user_assignments ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.project_user_assignments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: projects; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.projects (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    name text NOT NULL,
    thumbnail text,
    is_collective boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    code text,
    target_type character varying(255)
);


--
-- Name: projects_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.projects ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.projects_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: purchased_test_users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.purchased_test_users (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    user_id bigint,
    purchased_test_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    start_date timestamp(0) without time zone,
    end_date timestamp(0) without time zone,
    subtests jsonb,
    status character varying(255) DEFAULT 'available on condition'::character varying,
    actual_start_date timestamp(0) without time zone,
    actual_end_date timestamp(0) without time zone,
    voucher_status character varying(255),
    voucher_code character varying(255),
    CONSTRAINT purchased_test_users_status_check CHECK (((status)::text = ANY ((ARRAY['available on condition'::character varying, 'available'::character varying, 'expired'::character varying, 'done'::character varying])::text[]))),
    CONSTRAINT purchased_test_users_voucher_status_check CHECK (((voucher_status)::text = ANY ((ARRAY['active'::character varying, 'redeemed'::character varying, 'not_redeemed'::character varying, 'expired'::character varying])::text[])))
);


--
-- Name: purchased_test_users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.purchased_test_users ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.purchased_test_users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: purchased_test_vouchers; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.purchased_test_vouchers (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    purchased_test_id bigint,
    voucher_id bigint,
    voucher_status character varying(255) DEFAULT 'active'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    CONSTRAINT purchased_test_vouchers_voucher_status_check CHECK (((voucher_status)::text = ANY ((ARRAY['active'::character varying, 'redeemed'::character varying, 'not_redeemed'::character varying, 'expired'::character varying])::text[])))
);


--
-- Name: purchased_test_vouchers_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.purchased_test_vouchers ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.purchased_test_vouchers_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: purchased_tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.purchased_tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    name character varying(255) NOT NULL,
    code character varying(255) NOT NULL,
    description text NOT NULL,
    type character varying(255) NOT NULL,
    duration integer NOT NULL,
    total_score integer NOT NULL,
    total_price numeric(30,20) NOT NULL,
    thumbnail text NOT NULL,
    is_use_camera boolean NOT NULL,
    is_use_automatic_assessment boolean NOT NULL,
    is_show_test_result boolean NOT NULL,
    quantity integer DEFAULT 1 NOT NULL,
    start_date timestamp(0) without time zone NOT NULL,
    end_date timestamp(0) without time zone NOT NULL,
    shift character varying(255) NOT NULL,
    category_name character varying(255) NOT NULL,
    subtests jsonb NOT NULL,
    status character varying(255) DEFAULT 'available on condition'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    package_test_id bigint,
    CONSTRAINT purchased_tests_status_check CHECK (((status)::text = ANY ((ARRAY['available on condition'::character varying, 'available'::character varying, 'expired'::character varying])::text[]))),
    CONSTRAINT purchased_tests_type_check CHECK (((type)::text = ANY ((ARRAY['online'::character varying, 'offline'::character varying])::text[])))
);


--
-- Name: purchased_tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.purchased_tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.purchased_tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: quality_control_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.quality_control_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT quality_control_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT quality_control_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT quality_control_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT quality_control_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: quality_control_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.quality_control_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.quality_control_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: quantitative_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.quantitative_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    age integer NOT NULL,
    raw integer NOT NULL,
    measure numeric(8,2) NOT NULL,
    std_error numeric(8,2) NOT NULL,
    percentile integer NOT NULL,
    standard_scores numeric(30,20) NOT NULL,
    scores numeric(30,20) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: quantitative_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.quantitative_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.quantitative_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: question_categories; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.question_categories (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    instruction_title character varying(255) NOT NULL,
    instruction_description text NOT NULL,
    instruction_attachment text,
    sample_question_description text NOT NULL,
    sample_question_attachment text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    type character varying(255) NOT NULL,
    sample_question_choices jsonb,
    sample_question_literature_title text,
    sample_question_literature_content text,
    CONSTRAINT question_categories_type_check CHECK (((type)::text = ANY (ARRAY[('Pilihan Ganda'::character varying)::text, ('Pilihan Ganda Bacaan'::character varying)::text, ('Essay'::character varying)::text, ('Most-Least'::character varying)::text, ('Skala Likert'::character varying)::text])))
);


--
-- Name: question_categories_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.question_categories ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.question_categories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: questions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.questions (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    literature_id bigint,
    question_category_id bigint,
    description text NOT NULL,
    level character varying(255),
    attachment text,
    choices jsonb NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    code text,
    section character varying(255),
    settings jsonb,
    CONSTRAINT questions_level_check CHECK (((level)::text = ANY (ARRAY[('easy'::character varying)::text, ('medium'::character varying)::text, ('hard'::character varying)::text])))
);


--
-- Name: questions_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.questions ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.questions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: reading_comprehension_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.reading_comprehension_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    age integer NOT NULL,
    raw integer NOT NULL,
    measure numeric(8,2) NOT NULL,
    std_error numeric(8,2) NOT NULL,
    percentile numeric(8,2) NOT NULL,
    standard_scores numeric(30,20) NOT NULL,
    scores numeric(30,20) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: reading_comprehension_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.reading_comprehension_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.reading_comprehension_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: role_has_permissions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.role_has_permissions (
    permission_id bigint NOT NULL,
    role_id bigint NOT NULL
);


--
-- Name: roles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.roles (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    guard_name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    area character varying(255) DEFAULT 'apps'::character varying NOT NULL,
    CONSTRAINT roles_area_check CHECK (((area)::text = ANY (ARRAY[('apps'::character varying)::text, ('projects'::character varying)::text])))
);


--
-- Name: roles_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.roles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: roles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.roles_id_seq OWNED BY public.roles.id;


--
-- Name: scheduled_package_tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.scheduled_package_tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    scheduled_test_id bigint,
    test_package_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: scheduled_package_tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.scheduled_package_tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.scheduled_package_tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: scheduled_purchased_tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.scheduled_purchased_tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    scheduled_test_id bigint,
    purchased_test_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: scheduled_purchased_tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.scheduled_purchased_tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.scheduled_purchased_tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: scheduled_test_assignments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.scheduled_test_assignments (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    test_id bigint,
    scheduled_test_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'psychologyuiteams@mail.com'::character varying NOT NULL,
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: scheduled_test_assigments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.scheduled_test_assignments ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.scheduled_test_assigments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: scheduled_test_users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.scheduled_test_users (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    user_id bigint,
    scheduled_test_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'psychologyuiteams@mail.com'::character varying NOT NULL,
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    is_favorite boolean DEFAULT false NOT NULL
);


--
-- Name: scheduled_test_users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.scheduled_test_users ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.scheduled_test_users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: scheduled_tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.scheduled_tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    pricing_category character varying(255) DEFAULT 'free'::character varying NOT NULL,
    basic_price numeric(30,20) DEFAULT '0'::numeric NOT NULL,
    start_date timestamp(0) without time zone,
    end_date timestamp(0) without time zone,
    shift integer,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'psychologyuiteams@mail.com'::character varying NOT NULL,
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    code text,
    duration integer,
    CONSTRAINT scheduled_tests_pricing_category_check CHECK (((pricing_category)::text = ANY (ARRAY[('free'::character varying)::text, ('paid'::character varying)::text])))
);


--
-- Name: scheduled_tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.scheduled_tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.scheduled_tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: science_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.science_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT science_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT science_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT science_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT science_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: science_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.science_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.science_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: social_facilitating_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.social_facilitating_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT social_facilitating_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT social_facilitating_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT social_facilitating_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT social_facilitating_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: social_facilitating_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.social_facilitating_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.social_facilitating_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: social_science_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.social_science_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    gender character varying(255) NOT NULL,
    ap_raw integer NOT NULL,
    ap_percentile integer NOT NULL,
    ap_std_error numeric(10,4) NOT NULL,
    ap_standard_score numeric(10,4) NOT NULL,
    ap_t_score numeric(8,2) NOT NULL,
    ap_category character varying(255) NOT NULL,
    pc_raw integer NOT NULL,
    pc_percentile integer NOT NULL,
    pc_std_error numeric(10,4) NOT NULL,
    pc_standard_score numeric(10,4) NOT NULL,
    pc_t_score numeric(8,2) NOT NULL,
    pc_category character varying(255) NOT NULL,
    op_raw integer NOT NULL,
    op_percentile integer NOT NULL,
    op_std_error numeric(10,4) NOT NULL,
    op_standard_score numeric(10,4) NOT NULL,
    op_t_score numeric(8,2) NOT NULL,
    op_category character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT social_science_norms_ap_category_check CHECK (((ap_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT social_science_norms_gender_check CHECK (((gender)::text = ANY (ARRAY[('Laki-laki'::character varying)::text, ('Perempuan'::character varying)::text, ('Umum'::character varying)::text]))),
    CONSTRAINT social_science_norms_op_category_check CHECK (((op_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT social_science_norms_pc_category_check CHECK (((pc_category)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text])))
);


--
-- Name: social_science_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.social_science_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.social_science_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: subtest_tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.subtest_tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    subtest_id bigint,
    test_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'psychologyuiteams@mail.com'::character varying NOT NULL,
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: subtest_tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.subtest_tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.subtest_tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: subtests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.subtests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    test_component_id bigint,
    title character varying(255) NOT NULL,
    number_of_questions integer,
    duration integer,
    score_maximum integer,
    is_have_time_limit boolean,
    is_back_to_previous_question boolean,
    is_random_questions boolean,
    is_random_answers boolean,
    number_of_easy_questions integer,
    number_of_medium_questions integer,
    number_of_hard_questions integer,
    number_of_points integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'psychologyuiteams@mail.com'::character varying NOT NULL,
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: subtests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.subtests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.subtests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: test_categories; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.test_categories (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) NOT NULL,
    updated_by character varying(255) NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: test_categories_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.test_categories ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.test_categories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: test_category_assignments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.test_category_assignments (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    test_component_id bigint,
    test_category_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) NOT NULL,
    updated_by character varying(255) NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: test_category_assignments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.test_category_assignments ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.test_category_assignments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: test_components; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.test_components (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) NOT NULL,
    updated_by character varying(255) NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: test_components_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.test_components ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.test_components_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: test_feedback; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.test_feedback (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    purchased_test_user_id bigint,
    test_instruction_rating integer,
    is_have_technical_problems boolean DEFAULT false,
    technical_problems jsonb,
    addition_technical_problems text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    participant_purchased_tests_id bigint
);


--
-- Name: test_feedback_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.test_feedback ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.test_feedback_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: test_packages; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.test_packages (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    thumbnail text,
    name character varying(255),
    description text,
    price numeric(30,20) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: test_packages_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.test_packages ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.test_packages_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: test_payments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.test_payments (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    invoice_id bigint,
    transaction_date timestamp(0) with time zone NOT NULL,
    transaction_id text,
    payment_method character varying(255),
    virtual_account_number character varying(255),
    amount numeric(30,20),
    payment_date timestamp(0) with time zone NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    ref_number character varying(255)
);


--
-- Name: test_payments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.test_payments ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.test_payments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: tests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.tests (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    test_category_id bigint,
    name character varying(255) NOT NULL,
    description text NOT NULL,
    status character varying(255) DEFAULT 'draft'::character varying NOT NULL,
    type character varying(255) DEFAULT 'online'::character varying NOT NULL,
    duration integer DEFAULT 0 NOT NULL,
    total_score integer DEFAULT 0 NOT NULL,
    thumbnail text,
    is_use_camera boolean DEFAULT false NOT NULL,
    is_use_automatic_assessment boolean DEFAULT false NOT NULL,
    is_show_test_result boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    code text,
    CONSTRAINT tests_status_check CHECK (((status)::text = ANY (ARRAY[('draft'::character varying)::text, ('activated'::character varying)::text, ('deactivated'::character varying)::text]))),
    CONSTRAINT tests_type_check CHECK (((type)::text = ANY (ARRAY[('online'::character varying)::text, ('offline'::character varying)::text])))
);


--
-- Name: tests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.tests ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.tests_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    company_id bigint,
    nik character varying(16),
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    verification_code text,
    type character varying(255) DEFAULT 'individual'::character varying NOT NULL,
    is_onboard boolean DEFAULT false NOT NULL,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    birthdate timestamp(0) without time zone,
    birthplace character varying(255),
    gender character varying(255),
    address text,
    province character varying(255),
    city character varying(255),
    education character varying(255),
    major character varying(255),
    phone_number character varying(20),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone,
    occupation character varying(255),
    code character varying(255),
    CONSTRAINT users_gender_check CHECK (((gender)::text = ANY (ARRAY[('pria'::character varying)::text, ('wanita'::character varying)::text]))),
    CONSTRAINT users_type_check CHECK (((type)::text = ANY (ARRAY[('company'::character varying)::text, ('individual'::character varying)::text, ('practitioner'::character varying)::text])))
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.users ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: visualization_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.visualization_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    age integer NOT NULL,
    raw integer NOT NULL,
    measure numeric(8,2) NOT NULL,
    std_error numeric(8,2) NOT NULL,
    percentile integer NOT NULL,
    standard_scores numeric(30,20) NOT NULL,
    scores numeric(30,20) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: visualization_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.visualization_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.visualization_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: vouchers; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.vouchers (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    code character varying(6) NOT NULL,
    quantity integer NOT NULL,
    expired_at timestamp(0) without time zone NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255),
    updated_by character varying(255),
    deleted_at timestamp(0) without time zone
);


--
-- Name: vouchers_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.vouchers ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.vouchers_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: working_memory_norms; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.working_memory_norms (
    id bigint NOT NULL,
    app_id character varying(15) NOT NULL,
    age integer NOT NULL,
    raw integer NOT NULL,
    measure numeric(8,2) NOT NULL,
    std_error numeric(8,2) NOT NULL,
    percentile integer NOT NULL,
    standard_scores numeric(30,20) NOT NULL,
    scores numeric(30,20) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    updated_by character varying(255) DEFAULT 'SMARTI admin'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone
);


--
-- Name: working_memory_norms_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

ALTER TABLE public.working_memory_norms ALTER COLUMN id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.working_memory_norms_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: invoices id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invoices ALTER COLUMN id SET DEFAULT nextval('public.invoices_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: permissions id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permissions ALTER COLUMN id SET DEFAULT nextval('public.permissions_id_seq'::regclass);


--
-- Name: roles id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles ALTER COLUMN id SET DEFAULT nextval('public.roles_id_seq'::regclass);


--
-- Name: artistic_norms artistic_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.artistic_norms
    ADD CONSTRAINT artistic_norms_app_id_unique UNIQUE (app_id);


--
-- Name: artistic_norms artistic_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.artistic_norms
    ADD CONSTRAINT artistic_norms_pkey PRIMARY KEY (id);


--
-- Name: basic_service_norms basic_service_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.basic_service_norms
    ADD CONSTRAINT basic_service_norms_app_id_unique UNIQUE (app_id);


--
-- Name: basic_service_norms basic_service_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.basic_service_norms
    ADD CONSTRAINT basic_service_norms_pkey PRIMARY KEY (id);


--
-- Name: business_detail_norms business_detail_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.business_detail_norms
    ADD CONSTRAINT business_detail_norms_app_id_unique UNIQUE (app_id);


--
-- Name: business_detail_norms business_detail_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.business_detail_norms
    ADD CONSTRAINT business_detail_norms_pkey PRIMARY KEY (id);


--
-- Name: business_system_norms business_system_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.business_system_norms
    ADD CONSTRAINT business_system_norms_app_id_unique UNIQUE (app_id);


--
-- Name: business_system_norms business_system_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.business_system_norms
    ADD CONSTRAINT business_system_norms_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: career_interest_test_results career_interest_test_results_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.career_interest_test_results
    ADD CONSTRAINT career_interest_test_results_app_id_unique UNIQUE (app_id);


--
-- Name: career_interest_test_results career_interest_test_results_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.career_interest_test_results
    ADD CONSTRAINT career_interest_test_results_pkey PRIMARY KEY (id);


--
-- Name: companies companies_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.companies
    ADD CONSTRAINT companies_app_id_unique UNIQUE (app_id);


--
-- Name: companies companies_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.companies
    ADD CONSTRAINT companies_email_unique UNIQUE (email);


--
-- Name: companies companies_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.companies
    ADD CONSTRAINT companies_pkey PRIMARY KEY (id);


--
-- Name: company_project_assignments company_project_assignments_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_project_assignments
    ADD CONSTRAINT company_project_assignments_app_id_unique UNIQUE (app_id);


--
-- Name: company_project_assignments company_project_assignments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_project_assignments
    ADD CONSTRAINT company_project_assignments_pkey PRIMARY KEY (id);


--
-- Name: company_purchased_tests company_purchased_tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_purchased_tests
    ADD CONSTRAINT company_purchased_tests_app_id_unique UNIQUE (app_id);


--
-- Name: company_purchased_tests company_purchased_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_purchased_tests
    ADD CONSTRAINT company_purchased_tests_pkey PRIMARY KEY (id);


--
-- Name: company_scheduled_tests company_scheduled_tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_scheduled_tests
    ADD CONSTRAINT company_scheduled_tests_app_id_unique UNIQUE (app_id);


--
-- Name: company_scheduled_tests company_scheduled_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_scheduled_tests
    ADD CONSTRAINT company_scheduled_tests_pkey PRIMARY KEY (id);


--
-- Name: company_test_packages company_test_packages_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_test_packages
    ADD CONSTRAINT company_test_packages_app_id_unique UNIQUE (app_id);


--
-- Name: company_test_packages company_test_packages_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_test_packages
    ADD CONSTRAINT company_test_packages_pkey PRIMARY KEY (id);


--
-- Name: composite_scores composite_scores_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.composite_scores
    ADD CONSTRAINT composite_scores_app_id_unique UNIQUE (app_id);


--
-- Name: composite_scores composite_scores_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.composite_scores
    ADD CONSTRAINT composite_scores_pkey PRIMARY KEY (id);


--
-- Name: construction_repair_norms construction_repair_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.construction_repair_norms
    ADD CONSTRAINT construction_repair_norms_app_id_unique UNIQUE (app_id);


--
-- Name: construction_repair_norms construction_repair_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.construction_repair_norms
    ADD CONSTRAINT construction_repair_norms_pkey PRIMARY KEY (id);


--
-- Name: data_processing_norms data_processing_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.data_processing_norms
    ADD CONSTRAINT data_processing_norms_app_id_unique UNIQUE (app_id);


--
-- Name: data_processing_norms data_processing_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.data_processing_norms
    ADD CONSTRAINT data_processing_norms_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: financial_analysis_norms financial_analysis_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.financial_analysis_norms
    ADD CONSTRAINT financial_analysis_norms_app_id_unique UNIQUE (app_id);


--
-- Name: financial_analysis_norms financial_analysis_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.financial_analysis_norms
    ADD CONSTRAINT financial_analysis_norms_pkey PRIMARY KEY (id);


--
-- Name: helping_norms helping_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.helping_norms
    ADD CONSTRAINT helping_norms_app_id_unique UNIQUE (app_id);


--
-- Name: helping_norms helping_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.helping_norms
    ADD CONSTRAINT helping_norms_pkey PRIMARY KEY (id);


--
-- Name: induction_norms induction_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.induction_norms
    ADD CONSTRAINT induction_norms_app_id_unique UNIQUE (app_id);


--
-- Name: induction_norms induction_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.induction_norms
    ADD CONSTRAINT induction_norms_pkey PRIMARY KEY (id);


--
-- Name: influence_norms influence_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.influence_norms
    ADD CONSTRAINT influence_norms_app_id_unique UNIQUE (app_id);


--
-- Name: influence_norms influence_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.influence_norms
    ADD CONSTRAINT influence_norms_pkey PRIMARY KEY (id);


--
-- Name: intelligence_categories intelligence_categories_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.intelligence_categories
    ADD CONSTRAINT intelligence_categories_app_id_unique UNIQUE (app_id);


--
-- Name: intelligence_categories intelligence_categories_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.intelligence_categories
    ADD CONSTRAINT intelligence_categories_pkey PRIMARY KEY (id);


--
-- Name: intelligence_interpretations intelligence_interpretations_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.intelligence_interpretations
    ADD CONSTRAINT intelligence_interpretations_app_id_unique UNIQUE (app_id);


--
-- Name: intelligence_interpretations intelligence_interpretations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.intelligence_interpretations
    ADD CONSTRAINT intelligence_interpretations_pkey PRIMARY KEY (id);


--
-- Name: intelligence_test_results intelligence_test_results_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.intelligence_test_results
    ADD CONSTRAINT intelligence_test_results_app_id_unique UNIQUE (app_id);


--
-- Name: intelligence_test_results intelligence_test_results_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.intelligence_test_results
    ADD CONSTRAINT intelligence_test_results_pkey PRIMARY KEY (id);


--
-- Name: interest_career_dimensions interest_career_dimensions_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.interest_career_dimensions
    ADD CONSTRAINT interest_career_dimensions_app_id_unique UNIQUE (app_id);


--
-- Name: interest_career_dimensions interest_career_dimensions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.interest_career_dimensions
    ADD CONSTRAINT interest_career_dimensions_pkey PRIMARY KEY (id);


--
-- Name: interest_career_scales interest_career_scales_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.interest_career_scales
    ADD CONSTRAINT interest_career_scales_app_id_unique UNIQUE (app_id);


--
-- Name: interest_career_scales interest_career_scales_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.interest_career_scales
    ADD CONSTRAINT interest_career_scales_pkey PRIMARY KEY (id);


--
-- Name: invoice_purchased_tests invoice_purchased_tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invoice_purchased_tests
    ADD CONSTRAINT invoice_purchased_tests_app_id_unique UNIQUE (app_id);


--
-- Name: invoice_purchased_tests invoice_purchased_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invoice_purchased_tests
    ADD CONSTRAINT invoice_purchased_tests_pkey PRIMARY KEY (id);


--
-- Name: invoice_test_payments invoice_test_payments_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invoice_test_payments
    ADD CONSTRAINT invoice_test_payments_app_id_unique UNIQUE (app_id);


--
-- Name: invoice_test_payments invoice_test_payments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invoice_test_payments
    ADD CONSTRAINT invoice_test_payments_pkey PRIMARY KEY (id);


--
-- Name: invoices invoices_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invoices
    ADD CONSTRAINT invoices_app_id_unique UNIQUE (app_id);


--
-- Name: invoices invoices_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invoices
    ADD CONSTRAINT invoices_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: literatures literatures_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.literatures
    ADD CONSTRAINT literatures_app_id_unique UNIQUE (app_id);


--
-- Name: literatures literatures_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.literatures
    ADD CONSTRAINT literatures_pkey PRIMARY KEY (id);


--
-- Name: managing_norms managing_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.managing_norms
    ADD CONSTRAINT managing_norms_app_id_unique UNIQUE (app_id);


--
-- Name: managing_norms managing_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.managing_norms
    ADD CONSTRAINT managing_norms_pkey PRIMARY KEY (id);


--
-- Name: manual_work_norms manual_work_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.manual_work_norms
    ADD CONSTRAINT manual_work_norms_app_id_unique UNIQUE (app_id);


--
-- Name: manual_work_norms manual_work_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.manual_work_norms
    ADD CONSTRAINT manual_work_norms_pkey PRIMARY KEY (id);


--
-- Name: measuring_instrument_questions measuring_instrument_questions_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.measuring_instrument_questions
    ADD CONSTRAINT measuring_instrument_questions_app_id_unique UNIQUE (app_id);


--
-- Name: measuring_instrument_questions measuring_instrument_questions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.measuring_instrument_questions
    ADD CONSTRAINT measuring_instrument_questions_pkey PRIMARY KEY (id);


--
-- Name: measuring_instrument_subtests measuring_instrument_subtests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.measuring_instrument_subtests
    ADD CONSTRAINT measuring_instrument_subtests_app_id_unique UNIQUE (app_id);


--
-- Name: measuring_instrument_subtests measuring_instrument_subtests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.measuring_instrument_subtests
    ADD CONSTRAINT measuring_instrument_subtests_pkey PRIMARY KEY (id);


--
-- Name: measuring_instruments measuring_instruments_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.measuring_instruments
    ADD CONSTRAINT measuring_instruments_app_id_unique UNIQUE (app_id);


--
-- Name: measuring_instruments measuring_instruments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.measuring_instruments
    ADD CONSTRAINT measuring_instruments_pkey PRIMARY KEY (id);


--
-- Name: mechanical_norms mechanical_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mechanical_norms
    ADD CONSTRAINT mechanical_norms_app_id_unique UNIQUE (app_id);


--
-- Name: mechanical_norms mechanical_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mechanical_norms
    ADD CONSTRAINT mechanical_norms_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: model_has_permissions model_has_permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.model_has_permissions
    ADD CONSTRAINT model_has_permissions_pkey PRIMARY KEY (permission_id, model_id, model_type);


--
-- Name: model_has_roles model_has_roles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.model_has_roles
    ADD CONSTRAINT model_has_roles_pkey PRIMARY KEY (role_id, model_id, model_type);


--
-- Name: nature_outdoor_norms nature_outdoor_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nature_outdoor_norms
    ADD CONSTRAINT nature_outdoor_norms_app_id_unique UNIQUE (app_id);


--
-- Name: nature_outdoor_norms nature_outdoor_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.nature_outdoor_norms
    ADD CONSTRAINT nature_outdoor_norms_pkey PRIMARY KEY (id);


--
-- Name: package_test_users package_test_users_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.package_test_users
    ADD CONSTRAINT package_test_users_app_id_unique UNIQUE (app_id);


--
-- Name: package_test_users package_test_users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.package_test_users
    ADD CONSTRAINT package_test_users_pkey PRIMARY KEY (id);


--
-- Name: participant_purchased_tests participant_purchased_tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.participant_purchased_tests
    ADD CONSTRAINT participant_purchased_tests_app_id_unique UNIQUE (app_id);


--
-- Name: participant_purchased_tests participant_purchased_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.participant_purchased_tests
    ADD CONSTRAINT participant_purchased_tests_pkey PRIMARY KEY (id);


--
-- Name: participant_tests participant_tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.participant_tests
    ADD CONSTRAINT participant_tests_app_id_unique UNIQUE (app_id);


--
-- Name: participant_tests participant_tests_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.participant_tests
    ADD CONSTRAINT participant_tests_email_unique UNIQUE (email);


--
-- Name: participant_tests participant_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.participant_tests
    ADD CONSTRAINT participant_tests_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: payment_purchased_tests payment_purchased_tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payment_purchased_tests
    ADD CONSTRAINT payment_purchased_tests_app_id_unique UNIQUE (app_id);


--
-- Name: payment_purchased_tests payment_purchased_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payment_purchased_tests
    ADD CONSTRAINT payment_purchased_tests_pkey PRIMARY KEY (id);


--
-- Name: perceptual_speed_norms perceptual_speed_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.perceptual_speed_norms
    ADD CONSTRAINT perceptual_speed_norms_app_id_unique UNIQUE (app_id);


--
-- Name: perceptual_speed_norms perceptual_speed_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.perceptual_speed_norms
    ADD CONSTRAINT perceptual_speed_norms_pkey PRIMARY KEY (id);


--
-- Name: permissions permissions_name_guard_name_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_name_guard_name_unique UNIQUE (name, guard_name);


--
-- Name: permissions permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_pkey PRIMARY KEY (id);


--
-- Name: personal_service_norms personal_service_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_service_norms
    ADD CONSTRAINT personal_service_norms_app_id_unique UNIQUE (app_id);


--
-- Name: personal_service_norms personal_service_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.personal_service_norms
    ADD CONSTRAINT personal_service_norms_pkey PRIMARY KEY (id);


--
-- Name: project_scheduled_test_assignments project_scheduled_test_assignments_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.project_scheduled_test_assignments
    ADD CONSTRAINT project_scheduled_test_assignments_app_id_unique UNIQUE (app_id);


--
-- Name: project_scheduled_test_assignments project_scheduled_test_assignments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.project_scheduled_test_assignments
    ADD CONSTRAINT project_scheduled_test_assignments_pkey PRIMARY KEY (id);


--
-- Name: project_user_assignments project_user_assignments_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.project_user_assignments
    ADD CONSTRAINT project_user_assignments_app_id_unique UNIQUE (app_id);


--
-- Name: project_user_assignments project_user_assignments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.project_user_assignments
    ADD CONSTRAINT project_user_assignments_pkey PRIMARY KEY (id);


--
-- Name: projects projects_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.projects
    ADD CONSTRAINT projects_app_id_unique UNIQUE (app_id);


--
-- Name: projects projects_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.projects
    ADD CONSTRAINT projects_pkey PRIMARY KEY (id);


--
-- Name: purchased_test_users purchased_test_users_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchased_test_users
    ADD CONSTRAINT purchased_test_users_app_id_unique UNIQUE (app_id);


--
-- Name: purchased_test_users purchased_test_users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchased_test_users
    ADD CONSTRAINT purchased_test_users_pkey PRIMARY KEY (id);


--
-- Name: purchased_test_vouchers purchased_test_vouchers_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchased_test_vouchers
    ADD CONSTRAINT purchased_test_vouchers_app_id_unique UNIQUE (app_id);


--
-- Name: purchased_test_vouchers purchased_test_vouchers_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchased_test_vouchers
    ADD CONSTRAINT purchased_test_vouchers_pkey PRIMARY KEY (id);


--
-- Name: purchased_tests purchased_tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchased_tests
    ADD CONSTRAINT purchased_tests_app_id_unique UNIQUE (app_id);


--
-- Name: purchased_tests purchased_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchased_tests
    ADD CONSTRAINT purchased_tests_pkey PRIMARY KEY (id);


--
-- Name: quality_control_norms quality_control_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.quality_control_norms
    ADD CONSTRAINT quality_control_norms_app_id_unique UNIQUE (app_id);


--
-- Name: quality_control_norms quality_control_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.quality_control_norms
    ADD CONSTRAINT quality_control_norms_pkey PRIMARY KEY (id);


--
-- Name: quantitative_norms quantitative_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.quantitative_norms
    ADD CONSTRAINT quantitative_norms_app_id_unique UNIQUE (app_id);


--
-- Name: quantitative_norms quantitative_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.quantitative_norms
    ADD CONSTRAINT quantitative_norms_pkey PRIMARY KEY (id);


--
-- Name: question_categories question_categories_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.question_categories
    ADD CONSTRAINT question_categories_app_id_unique UNIQUE (app_id);


--
-- Name: question_categories question_categories_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.question_categories
    ADD CONSTRAINT question_categories_pkey PRIMARY KEY (id);


--
-- Name: questions questions_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.questions
    ADD CONSTRAINT questions_app_id_unique UNIQUE (app_id);


--
-- Name: questions questions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.questions
    ADD CONSTRAINT questions_pkey PRIMARY KEY (id);


--
-- Name: reading_comprehension_norms reading_comprehension_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reading_comprehension_norms
    ADD CONSTRAINT reading_comprehension_norms_app_id_unique UNIQUE (app_id);


--
-- Name: reading_comprehension_norms reading_comprehension_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reading_comprehension_norms
    ADD CONSTRAINT reading_comprehension_norms_pkey PRIMARY KEY (id);


--
-- Name: role_has_permissions role_has_permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.role_has_permissions
    ADD CONSTRAINT role_has_permissions_pkey PRIMARY KEY (permission_id, role_id);


--
-- Name: roles roles_name_guard_name_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_name_guard_name_unique UNIQUE (name, guard_name);


--
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id);


--
-- Name: scheduled_package_tests scheduled_package_tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_package_tests
    ADD CONSTRAINT scheduled_package_tests_app_id_unique UNIQUE (app_id);


--
-- Name: scheduled_package_tests scheduled_package_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_package_tests
    ADD CONSTRAINT scheduled_package_tests_pkey PRIMARY KEY (id);


--
-- Name: scheduled_purchased_tests scheduled_purchased_tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_purchased_tests
    ADD CONSTRAINT scheduled_purchased_tests_app_id_unique UNIQUE (app_id);


--
-- Name: scheduled_purchased_tests scheduled_purchased_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_purchased_tests
    ADD CONSTRAINT scheduled_purchased_tests_pkey PRIMARY KEY (id);


--
-- Name: scheduled_test_assignments scheduled_test_assigments_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_test_assignments
    ADD CONSTRAINT scheduled_test_assigments_app_id_unique UNIQUE (app_id);


--
-- Name: scheduled_test_assignments scheduled_test_assigments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_test_assignments
    ADD CONSTRAINT scheduled_test_assigments_pkey PRIMARY KEY (id);


--
-- Name: scheduled_test_users scheduled_test_users_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_test_users
    ADD CONSTRAINT scheduled_test_users_app_id_unique UNIQUE (app_id);


--
-- Name: scheduled_test_users scheduled_test_users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_test_users
    ADD CONSTRAINT scheduled_test_users_pkey PRIMARY KEY (id);


--
-- Name: scheduled_tests scheduled_tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_tests
    ADD CONSTRAINT scheduled_tests_app_id_unique UNIQUE (app_id);


--
-- Name: scheduled_tests scheduled_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_tests
    ADD CONSTRAINT scheduled_tests_pkey PRIMARY KEY (id);


--
-- Name: science_norms science_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.science_norms
    ADD CONSTRAINT science_norms_app_id_unique UNIQUE (app_id);


--
-- Name: science_norms science_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.science_norms
    ADD CONSTRAINT science_norms_pkey PRIMARY KEY (id);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: social_facilitating_norms social_facilitating_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.social_facilitating_norms
    ADD CONSTRAINT social_facilitating_norms_app_id_unique UNIQUE (app_id);


--
-- Name: social_facilitating_norms social_facilitating_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.social_facilitating_norms
    ADD CONSTRAINT social_facilitating_norms_pkey PRIMARY KEY (id);


--
-- Name: social_science_norms social_science_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.social_science_norms
    ADD CONSTRAINT social_science_norms_app_id_unique UNIQUE (app_id);


--
-- Name: social_science_norms social_science_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.social_science_norms
    ADD CONSTRAINT social_science_norms_pkey PRIMARY KEY (id);


--
-- Name: subtest_tests subtest_tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subtest_tests
    ADD CONSTRAINT subtest_tests_app_id_unique UNIQUE (app_id);


--
-- Name: subtest_tests subtest_tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subtest_tests
    ADD CONSTRAINT subtest_tests_pkey PRIMARY KEY (id);


--
-- Name: subtests subtests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subtests
    ADD CONSTRAINT subtests_app_id_unique UNIQUE (app_id);


--
-- Name: subtests subtests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subtests
    ADD CONSTRAINT subtests_pkey PRIMARY KEY (id);


--
-- Name: test_categories test_categories_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_categories
    ADD CONSTRAINT test_categories_app_id_unique UNIQUE (app_id);


--
-- Name: test_categories test_categories_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_categories
    ADD CONSTRAINT test_categories_pkey PRIMARY KEY (id);


--
-- Name: test_category_assignments test_category_assignments_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_category_assignments
    ADD CONSTRAINT test_category_assignments_app_id_unique UNIQUE (app_id);


--
-- Name: test_category_assignments test_category_assignments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_category_assignments
    ADD CONSTRAINT test_category_assignments_pkey PRIMARY KEY (id);


--
-- Name: test_components test_components_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_components
    ADD CONSTRAINT test_components_app_id_unique UNIQUE (app_id);


--
-- Name: test_components test_components_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_components
    ADD CONSTRAINT test_components_pkey PRIMARY KEY (id);


--
-- Name: test_feedback test_feedback_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_feedback
    ADD CONSTRAINT test_feedback_app_id_unique UNIQUE (app_id);


--
-- Name: test_feedback test_feedback_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_feedback
    ADD CONSTRAINT test_feedback_pkey PRIMARY KEY (id);


--
-- Name: test_packages test_packages_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_packages
    ADD CONSTRAINT test_packages_app_id_unique UNIQUE (app_id);


--
-- Name: test_packages test_packages_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_packages
    ADD CONSTRAINT test_packages_pkey PRIMARY KEY (id);


--
-- Name: test_payments test_payments_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_payments
    ADD CONSTRAINT test_payments_app_id_unique UNIQUE (app_id);


--
-- Name: test_payments test_payments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_payments
    ADD CONSTRAINT test_payments_pkey PRIMARY KEY (id);


--
-- Name: tests tests_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tests
    ADD CONSTRAINT tests_app_id_unique UNIQUE (app_id);


--
-- Name: tests tests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tests
    ADD CONSTRAINT tests_pkey PRIMARY KEY (id);


--
-- Name: users users_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_app_id_unique UNIQUE (app_id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_nik_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_nik_unique UNIQUE (nik);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: visualization_norms visualization_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.visualization_norms
    ADD CONSTRAINT visualization_norms_app_id_unique UNIQUE (app_id);


--
-- Name: visualization_norms visualization_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.visualization_norms
    ADD CONSTRAINT visualization_norms_pkey PRIMARY KEY (id);


--
-- Name: vouchers vouchers_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vouchers
    ADD CONSTRAINT vouchers_app_id_unique UNIQUE (app_id);


--
-- Name: vouchers vouchers_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vouchers
    ADD CONSTRAINT vouchers_code_unique UNIQUE (code);


--
-- Name: vouchers vouchers_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vouchers
    ADD CONSTRAINT vouchers_pkey PRIMARY KEY (id);


--
-- Name: working_memory_norms working_memory_norms_app_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.working_memory_norms
    ADD CONSTRAINT working_memory_norms_app_id_unique UNIQUE (app_id);


--
-- Name: working_memory_norms working_memory_norms_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.working_memory_norms
    ADD CONSTRAINT working_memory_norms_pkey PRIMARY KEY (id);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: model_has_permissions_model_id_model_type_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX model_has_permissions_model_id_model_type_index ON public.model_has_permissions USING btree (model_id, model_type);


--
-- Name: model_has_roles_model_id_model_type_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX model_has_roles_model_id_model_type_index ON public.model_has_roles USING btree (model_id, model_type);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: career_interest_test_results career_interest_test_results_participant_purchased_tests_id_for; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.career_interest_test_results
    ADD CONSTRAINT career_interest_test_results_participant_purchased_tests_id_for FOREIGN KEY (participant_purchased_tests_id) REFERENCES public.participant_purchased_tests(id);


--
-- Name: career_interest_test_results career_interest_test_results_purchased_test_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.career_interest_test_results
    ADD CONSTRAINT career_interest_test_results_purchased_test_user_id_foreign FOREIGN KEY (purchased_test_user_id) REFERENCES public.purchased_test_users(id);


--
-- Name: company_project_assignments company_project_assignments_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_project_assignments
    ADD CONSTRAINT company_project_assignments_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id);


--
-- Name: company_project_assignments company_project_assignments_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_project_assignments
    ADD CONSTRAINT company_project_assignments_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(id);


--
-- Name: company_purchased_tests company_purchased_tests_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_purchased_tests
    ADD CONSTRAINT company_purchased_tests_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id);


--
-- Name: company_purchased_tests company_purchased_tests_purchased_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_purchased_tests
    ADD CONSTRAINT company_purchased_tests_purchased_test_id_foreign FOREIGN KEY (purchased_test_id) REFERENCES public.purchased_tests(id);


--
-- Name: company_scheduled_tests company_scheduled_tests_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_scheduled_tests
    ADD CONSTRAINT company_scheduled_tests_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id);


--
-- Name: company_scheduled_tests company_scheduled_tests_scheduled_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_scheduled_tests
    ADD CONSTRAINT company_scheduled_tests_scheduled_test_id_foreign FOREIGN KEY (scheduled_test_id) REFERENCES public.scheduled_tests(id);


--
-- Name: company_test_packages company_test_packages_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_test_packages
    ADD CONSTRAINT company_test_packages_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id);


--
-- Name: company_test_packages company_test_packages_test_package_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_test_packages
    ADD CONSTRAINT company_test_packages_test_package_id_foreign FOREIGN KEY (package_test_id) REFERENCES public.test_packages(id);


--
-- Name: intelligence_test_results intelligence_test_results_participant_purchased_tests_id_foreig; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.intelligence_test_results
    ADD CONSTRAINT intelligence_test_results_participant_purchased_tests_id_foreig FOREIGN KEY (participant_purchased_tests_id) REFERENCES public.participant_purchased_tests(id);


--
-- Name: intelligence_test_results intelligence_test_results_purchased_test_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.intelligence_test_results
    ADD CONSTRAINT intelligence_test_results_purchased_test_user_id_foreign FOREIGN KEY (purchased_test_user_id) REFERENCES public.purchased_test_users(id);


--
-- Name: interest_career_scales interest_career_scales_interest_career_dimension_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.interest_career_scales
    ADD CONSTRAINT interest_career_scales_interest_career_dimension_id_foreign FOREIGN KEY (interest_career_dimension_id) REFERENCES public.interest_career_dimensions(id);


--
-- Name: invoice_purchased_tests invoice_purchased_tests_invoice_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invoice_purchased_tests
    ADD CONSTRAINT invoice_purchased_tests_invoice_id_foreign FOREIGN KEY (invoice_id) REFERENCES public.invoices(id);


--
-- Name: invoice_purchased_tests invoice_purchased_tests_purchased_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invoice_purchased_tests
    ADD CONSTRAINT invoice_purchased_tests_purchased_test_id_foreign FOREIGN KEY (purchased_test_id) REFERENCES public.purchased_tests(id);


--
-- Name: invoice_test_payments invoice_test_payments_invoice_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invoice_test_payments
    ADD CONSTRAINT invoice_test_payments_invoice_id_foreign FOREIGN KEY (invoice_id) REFERENCES public.invoices(id);


--
-- Name: invoice_test_payments invoice_test_payments_test_payment_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invoice_test_payments
    ADD CONSTRAINT invoice_test_payments_test_payment_id_foreign FOREIGN KEY (test_payment_id) REFERENCES public.test_payments(id);


--
-- Name: measuring_instrument_questions measuring_instrument_questions_measuring_instrument_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.measuring_instrument_questions
    ADD CONSTRAINT measuring_instrument_questions_measuring_instrument_id_foreign FOREIGN KEY (measuring_instrument_id) REFERENCES public.measuring_instruments(id);


--
-- Name: measuring_instrument_questions measuring_instrument_questions_question_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.measuring_instrument_questions
    ADD CONSTRAINT measuring_instrument_questions_question_id_foreign FOREIGN KEY (question_id) REFERENCES public.questions(id);


--
-- Name: measuring_instrument_subtests measuring_instrument_subtests_measuring_instrument_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.measuring_instrument_subtests
    ADD CONSTRAINT measuring_instrument_subtests_measuring_instrument_id_foreign FOREIGN KEY (measuring_instrument_id) REFERENCES public.measuring_instruments(id);


--
-- Name: measuring_instrument_subtests measuring_instrument_subtests_subtest_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.measuring_instrument_subtests
    ADD CONSTRAINT measuring_instrument_subtests_subtest_id_foreign FOREIGN KEY (subtest_id) REFERENCES public.subtests(id);


--
-- Name: measuring_instruments measuring_instruments_question_category_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.measuring_instruments
    ADD CONSTRAINT measuring_instruments_question_category_id_foreign FOREIGN KEY (question_category_id) REFERENCES public.question_categories(id);


--
-- Name: model_has_permissions model_has_permissions_permission_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.model_has_permissions
    ADD CONSTRAINT model_has_permissions_permission_id_foreign FOREIGN KEY (permission_id) REFERENCES public.permissions(id) ON DELETE CASCADE;


--
-- Name: model_has_roles model_has_roles_role_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.model_has_roles
    ADD CONSTRAINT model_has_roles_role_id_foreign FOREIGN KEY (role_id) REFERENCES public.roles(id) ON DELETE CASCADE;


--
-- Name: package_test_users package_test_users_package_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.package_test_users
    ADD CONSTRAINT package_test_users_package_test_id_foreign FOREIGN KEY (package_test_id) REFERENCES public.test_packages(id);


--
-- Name: package_test_users package_test_users_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.package_test_users
    ADD CONSTRAINT package_test_users_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: participant_purchased_tests participant_purchased_tests_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.participant_purchased_tests
    ADD CONSTRAINT participant_purchased_tests_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id);


--
-- Name: participant_purchased_tests participant_purchased_tests_participant_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.participant_purchased_tests
    ADD CONSTRAINT participant_purchased_tests_participant_test_id_foreign FOREIGN KEY (participant_test_id) REFERENCES public.participant_tests(id);


--
-- Name: participant_purchased_tests participant_purchased_tests_purchased_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.participant_purchased_tests
    ADD CONSTRAINT participant_purchased_tests_purchased_test_id_foreign FOREIGN KEY (purchased_test_id) REFERENCES public.purchased_tests(id);


--
-- Name: payment_purchased_tests payment_purchased_tests_purchased_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payment_purchased_tests
    ADD CONSTRAINT payment_purchased_tests_purchased_test_id_foreign FOREIGN KEY (purchased_test_id) REFERENCES public.purchased_tests(id);


--
-- Name: payment_purchased_tests payment_purchased_tests_test_payment_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payment_purchased_tests
    ADD CONSTRAINT payment_purchased_tests_test_payment_id_foreign FOREIGN KEY (test_payment_id) REFERENCES public.test_payments(id);


--
-- Name: project_scheduled_test_assignments project_scheduled_test_assignments_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.project_scheduled_test_assignments
    ADD CONSTRAINT project_scheduled_test_assignments_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(id);


--
-- Name: project_scheduled_test_assignments project_scheduled_test_assignments_scheduled_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.project_scheduled_test_assignments
    ADD CONSTRAINT project_scheduled_test_assignments_scheduled_test_id_foreign FOREIGN KEY (scheduled_test_id) REFERENCES public.scheduled_tests(id);


--
-- Name: project_user_assignments project_user_assignments_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.project_user_assignments
    ADD CONSTRAINT project_user_assignments_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(id);


--
-- Name: project_user_assignments project_user_assignments_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.project_user_assignments
    ADD CONSTRAINT project_user_assignments_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: purchased_test_users purchased_test_users_purchased_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchased_test_users
    ADD CONSTRAINT purchased_test_users_purchased_test_id_foreign FOREIGN KEY (purchased_test_id) REFERENCES public.purchased_tests(id);


--
-- Name: purchased_test_users purchased_test_users_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchased_test_users
    ADD CONSTRAINT purchased_test_users_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: purchased_test_vouchers purchased_test_vouchers_purchased_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchased_test_vouchers
    ADD CONSTRAINT purchased_test_vouchers_purchased_test_id_foreign FOREIGN KEY (purchased_test_id) REFERENCES public.purchased_tests(id);


--
-- Name: purchased_test_vouchers purchased_test_vouchers_voucher_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchased_test_vouchers
    ADD CONSTRAINT purchased_test_vouchers_voucher_id_foreign FOREIGN KEY (voucher_id) REFERENCES public.vouchers(id);


--
-- Name: purchased_tests purchased_tests_package_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchased_tests
    ADD CONSTRAINT purchased_tests_package_test_id_foreign FOREIGN KEY (package_test_id) REFERENCES public.test_packages(id);


--
-- Name: questions questions_literature_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.questions
    ADD CONSTRAINT questions_literature_id_foreign FOREIGN KEY (literature_id) REFERENCES public.literatures(id);


--
-- Name: questions questions_question_category_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.questions
    ADD CONSTRAINT questions_question_category_id_foreign FOREIGN KEY (question_category_id) REFERENCES public.question_categories(id);


--
-- Name: role_has_permissions role_has_permissions_permission_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.role_has_permissions
    ADD CONSTRAINT role_has_permissions_permission_id_foreign FOREIGN KEY (permission_id) REFERENCES public.permissions(id) ON DELETE CASCADE;


--
-- Name: role_has_permissions role_has_permissions_role_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.role_has_permissions
    ADD CONSTRAINT role_has_permissions_role_id_foreign FOREIGN KEY (role_id) REFERENCES public.roles(id) ON DELETE CASCADE;


--
-- Name: scheduled_package_tests scheduled_package_tests_scheduled_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_package_tests
    ADD CONSTRAINT scheduled_package_tests_scheduled_test_id_foreign FOREIGN KEY (scheduled_test_id) REFERENCES public.scheduled_tests(id);


--
-- Name: scheduled_package_tests scheduled_package_tests_test_package_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_package_tests
    ADD CONSTRAINT scheduled_package_tests_test_package_id_foreign FOREIGN KEY (test_package_id) REFERENCES public.test_packages(id);


--
-- Name: scheduled_purchased_tests scheduled_purchased_tests_purchased_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_purchased_tests
    ADD CONSTRAINT scheduled_purchased_tests_purchased_test_id_foreign FOREIGN KEY (purchased_test_id) REFERENCES public.purchased_tests(id);


--
-- Name: scheduled_purchased_tests scheduled_purchased_tests_scheduled_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_purchased_tests
    ADD CONSTRAINT scheduled_purchased_tests_scheduled_test_id_foreign FOREIGN KEY (scheduled_test_id) REFERENCES public.scheduled_tests(id);


--
-- Name: scheduled_test_assignments scheduled_test_assigments_scheduled_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_test_assignments
    ADD CONSTRAINT scheduled_test_assigments_scheduled_test_id_foreign FOREIGN KEY (scheduled_test_id) REFERENCES public.scheduled_tests(id);


--
-- Name: scheduled_test_assignments scheduled_test_assigments_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_test_assignments
    ADD CONSTRAINT scheduled_test_assigments_test_id_foreign FOREIGN KEY (test_id) REFERENCES public.tests(id);


--
-- Name: scheduled_test_users scheduled_test_users_scheduled_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_test_users
    ADD CONSTRAINT scheduled_test_users_scheduled_test_id_foreign FOREIGN KEY (scheduled_test_id) REFERENCES public.scheduled_tests(id);


--
-- Name: scheduled_test_users scheduled_test_users_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.scheduled_test_users
    ADD CONSTRAINT scheduled_test_users_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: subtest_tests subtest_tests_subtest_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subtest_tests
    ADD CONSTRAINT subtest_tests_subtest_id_foreign FOREIGN KEY (subtest_id) REFERENCES public.subtests(id);


--
-- Name: subtest_tests subtest_tests_test_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subtest_tests
    ADD CONSTRAINT subtest_tests_test_id_foreign FOREIGN KEY (test_id) REFERENCES public.tests(id);


--
-- Name: subtests subtests_test_component_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subtests
    ADD CONSTRAINT subtests_test_component_id_foreign FOREIGN KEY (test_component_id) REFERENCES public.test_components(id);


--
-- Name: test_category_assignments test_category_assignments_test_category_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_category_assignments
    ADD CONSTRAINT test_category_assignments_test_category_id_foreign FOREIGN KEY (test_category_id) REFERENCES public.test_categories(id);


--
-- Name: test_category_assignments test_category_assignments_test_component_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_category_assignments
    ADD CONSTRAINT test_category_assignments_test_component_id_foreign FOREIGN KEY (test_component_id) REFERENCES public.test_components(id);


--
-- Name: test_feedback test_feedback_participant_purchased_tests_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_feedback
    ADD CONSTRAINT test_feedback_participant_purchased_tests_id_foreign FOREIGN KEY (participant_purchased_tests_id) REFERENCES public.participant_purchased_tests(id);


--
-- Name: test_feedback test_feedback_purchased_test_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_feedback
    ADD CONSTRAINT test_feedback_purchased_test_user_id_foreign FOREIGN KEY (purchased_test_user_id) REFERENCES public.purchased_test_users(id);


--
-- Name: test_payments test_payments_invoice_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.test_payments
    ADD CONSTRAINT test_payments_invoice_id_foreign FOREIGN KEY (invoice_id) REFERENCES public.invoices(id);


--
-- Name: tests tests_test_category_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tests
    ADD CONSTRAINT tests_test_category_id_foreign FOREIGN KEY (test_category_id) REFERENCES public.test_categories(id);


--
-- Name: users users_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id);


--
-- PostgreSQL database dump complete
--

--
-- PostgreSQL database dump
--

-- Dumped from database version 16.6 (Postgres.app)
-- Dumped by pg_dump version 16.6 (Postgres.app)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_company_table	1
2	0001_01_01_000001_create_users_table	1
3	0001_01_01_000002_create_cache_table	1
4	0001_01_01_000003_create_jobs_table	1
5	2024_07_20_063943_create_permission_tables	1
6	2024_07_31_093120_create_reading_comprehension_norms	1
7	2024_08_01_002834_create_induction_norms	1
8	2024_08_01_003000_create_working_memory_norms	1
9	2024_08_01_003051_create_quantitative_norms	1
10	2024_08_01_003119_create_visualization_norms	1
11	2024_08_01_003143_create_perceptual_speed_norms	1
12	2024_09_04_024914_create_artistic_norms_tables	1
13	2024_09_04_033727_create_business_detail_norms_tables	1
14	2024_09_04_035232_create_basic_service_norms	1
15	2024_09_04_035620_create_business_system_norms	1
16	2024_09_04_035925_create_construction_repair_norms	1
17	2024_09_04_040305_create_data_processing_norms	1
18	2024_09_04_043352_create_financial_analysis_norms	1
19	2024_09_04_044010_create_helping_norms	1
20	2024_09_04_044418_create_influence_norms	1
21	2024_09_04_060557_create_mechanical_norms	1
22	2024_09_04_061009_create_managing_norms	1
23	2024_09_04_061236_create_manual_work_norms	1
24	2024_09_04_061726_create_nature_outdoor_norms	1
25	2024_09_04_062130_create_personal_service_norms	1
26	2024_09_04_062453_create_quality_control_norms	1
27	2024_09_04_062808_create_science_norms	1
28	2024_09_04_063104_create_social_facilitating_norms	1
29	2024_09_04_063422_create_social_science_norms	1
30	2024_09_04_064500_create_composite_scores	1
31	2024_09_17_020149_create_question_categories	1
32	2024_09_17_022151_create_literatures	1
33	2024_09_17_022753_create_questions	1
34	2024_09_25_061657_create_intelligence_categories	1
35	2024_09_25_063528_create_intelligence_interpretations	1
36	2024_09_25_095742_create_interest_career_dimensions	1
37	2024_09_27_022117_create_interest_career_scales	1
38	2024_10_01_093901_add_column_occupation_for_user	1
39	2024_10_02_132443_add_column_thumbnail_for_company	1
40	2024_10_09_033023_create_table_projects	1
41	2024_10_09_034158_create_table_project_user_assignments	1
42	2024_10_09_074015_create_table_test_categories	1
43	2024_10_09_082757_create_table_test_components	1
44	2024_10_10_032519_create_table_test_category_assignments	1
45	2024_10_14_024550_change_company_thumbnail_data_type	1
46	2024_10_19_025457_change_literatures_table	1
47	2024_10_19_030020_change_questions_table	1
48	2024_10_19_063348_change_question_categories_table	1
49	2024_10_19_070352_add_column_section_in_questions_table	1
50	2024_10_19_113103_add_column_deleted_at_intelligence_norms	1
51	2024_10_19_113850_add_column_deleted_at_interest_norms	1
52	2024_10_23_020242_change_table_questions	1
53	2024_10_23_020758_create_table_measuring_instruments	1
54	2024_10_23_021503_create_table_measuring_instrument_questions	1
55	2024_10_23_092624_create_subtests	1
56	2024_10_23_093239_create_measuring_instrument_subtests	1
57	2024_10_23_145438_create_tests	1
58	2024_10_24_011824_create_subtest_tests	1
59	2024_10_24_053004_drop_column_company_id_on_projects	1
60	2024_10_24_063046_create_scheduled_tests	1
61	2024_10_24_063356_change_project_user_assignments	1
62	2024_10_24_063503_create_company_project_assignments	1
63	2024_10_24_063617_create_project_scheduled_test_assignments	1
64	2024_10_24_084725_change_projects	1
65	2024_10_24_152508_drop_column_test_id_on_scheduled_tests	2
66	2024_10_24_160411_change_scheduled_tests	3
67	2024_10_24_160831_create_scheduled_test_assigments	3
68	2024_10_25_002847_change_tests	3
69	2024_10_25_002940_change_scheduled_tests	3
70	2024_10_25_032542_add_column_on_scheduled_tests	3
71	2024_10_26_040426_change_enum_question_category	3
72	2024_10_26_042853_added_new_enum_question_category	3
75	2024_10_26_102814_add_company_scheduled_test	4
76	2024_10_27_055413_change_column_scheduled_test	5
77	2024_10_27_081028_add_new_column_in_table_roles	6
79	2024_10_27_082552_add_new_column_in_table_measuring_instruments	7
104	2024_10_31_070018_add_table_vouchers	8
105	2024_10_31_072207_add_table_participant_tests	8
106	2024_10_31_083407_add_table_purchased_tests	8
107	2024_10_31_083426_add_table_company_purchased_tests	8
108	2024_10_31_090427_add_table_purchased_test_users	8
109	2024_10_31_092159_add_table_participant_purchased_tests	8
110	2024_11_03_060936_remove_column_price_in_table_projects	8
111	2024_11_03_061253_add_table_test_packages	8
112	2024_11_03_061810_add_foreign_key_package_in_scheduled_tests	8
113	2024_11_03_074935_change_table_scheduled_test_assigments	8
114	2024_11_03_084627_add_table_scheduled_test_users	8
115	2024_11_03_092926_change_table_scheduled_tests	8
116	2024_11_04_003520_change_table_pivot_scheduled_tests	8
117	2024_11_04_003846_add_table_scheduled_purchased_tests	8
118	2024_11_04_004358_remove_column_scheduled_test_id	8
119	2024_11_04_005059_remove_foreign_key_voucher_id	8
120	2024_11_04_010432_add_pivot_table_purchased_test_vouchers	8
121	2024_11_04_010635_remove_voucher_status	8
122	2024_11_05_020226_add_new_column_on_intermediate_purchased_tests	8
123	2024_11_06_043432_add_new_column_on_intermediate_purchased_test_users	8
124	2024_11_06_060522_add_table_intelligence_test_results	8
125	2024_11_06_082022_remove_parent_id_on_purchased_tests	8
126	2024_11_06_145455_add_column_interpretation_on_intelligence_test_results	8
128	2024_11_12_022404_add_table_career_interest_test_results	9
129	2024_11_14_013440_add_new_column_on_intermediate_participant_purchased_tests	10
130	2024_11_15_055636_add_table_test_feedback	11
131	2024_12_05_041324_add_column_setting_on_questions	12
132	2024_12_18_090340_add_column_code_on_companies	13
133	2024_12_18_134130_add_column_code_on_users	14
134	2024_12_19_075523_create_invoices	15
135	2024_12_19_075546_create_test_payments	15
136	2024_12_20_033929_add_foreign_key_in_test_payments	16
137	2024_12_24_062923_add_column_status_on_invoices	17
138	2024_12_24_092243_add_column_transaction_code_on_invoices	18
139	2024_12_28_133242_add_column_role_permission_on_project_user_assignment	19
140	2025_01_03_013249_add_column_interpretation_detai_on_intelligence_test_results	20
141	2025_01_03_062324_add_column_target_type_on_projects	21
145	2025_01_03_073803_create_column_user_type_on_project_user_assignments	22
146	2025_01_04_093423_remove_column_user_type	23
147	2025_01_07_100123_add_company_test_packages	24
148	2025_01_07_110557_rename_column_on_company_test_packages	25
149	2025_01_07_140455_add_column_duration_on_scheduled_test	26
150	2025_01_08_033534_add_package_test_users	27
151	2025_01_08_050708_add_column_app_id_on_package__test_users	28
158	2025_01_09_125433_add_new_column_on_question_categories	29
160	2025_01_10_064636_add_new_column_voucher_status	30
161	2025_01_11_064226_add_new_column_intelligence_test_results	31
162	2025_01_11_064615_add_new_column_career_interest_results	32
163	2025_01_11_064920_add_new_column_test_feedback	33
167	2025_01_13_033214_add_new_column_invoices	34
168	2025_01_13_040715_modify_column_on_invoices	34
169	2025_01_13_043857_add_foreign_key_in_invoices	35
170	2025_01_13_101342_change_table_test_payments	36
171	2025_01_14_023639_add_column_ref_number_in_test_payment	37
172	2025_01_14_031921_add_foreign_key_in_purchased_tests	38
179	2025_01_14_130017_add_foreign_key_in_invoices	39
180	2025_01_15_033905_add_foreign_key_in_test_payments	39
181	2025_01_16_014321_modify_foreign_key_invoices_test_payments	40
182	2025_01_20_023310_add_new_column_purchased_test_user_participants	41
187	2025_01_20_075546_add_new_column_on_invoices	42
188	2025_01_20_091634_add_new_column_on_invoices	43
189	2025_01_23_072746_modify_table_invoices	44
190	2025_01_23_073210_add_table_invoice_purchased_tests	45
191	2025_01_23_074109_add_table_payment_purchased_tests	46
192	2025_01_23_074523_modify_table_test_payments	47
194	2025_01_23_075459_add_table_invoice_payments	48
195	2025_01_26_025717_modify_table_scheduled_test	49
197	2025_01_26_033305_add_table_scheduled_package_tests	50
\.


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 197, true);


--
-- PostgreSQL database dump complete
--

