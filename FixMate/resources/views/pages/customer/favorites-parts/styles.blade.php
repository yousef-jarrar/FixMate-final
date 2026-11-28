<style>
    .favorites-page {
        padding-block: 30px 64px;
    }

    .favorites-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
    }

    .favorites-heading h1 {
        margin: 0 0 6px;
        font-size: clamp(26px, 4vw, 36px);
    }

    .favorites-heading p {
        margin: 0;
        color: #71817c;
    }

    .favorites-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .favorite-product {
        overflow: hidden;
        padding: 0;
        border: 1px solid #e4ece8;
        border-radius: 16px;
        background: #fff;
    }

    .favorite-product .directory-photo {
        display: block;
        width: 100%;
        height: 210px;
        object-fit: cover;
    }

    .favorite-product-body {
        display: grid;
        gap: 9px;
        padding: 16px;
    }

    .favorite-product-category {
        color: #176b5b;
        font-size: 13px;
        font-weight: 700;
    }

    .favorite-product h2 {
        margin: 0;
        font-size: 20px;
    }

    .favorite-product-vendor,
    .favorite-product-location {
        margin: 0;
        color: #71817c;
    }

    .favorite-product-footer,
    .favorite-product-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .favorite-product-footer {
        padding-top: 10px;
        border-top: 1px solid #edf1ef;
    }

    .favorite-product-price {
        color: #176b5b;
        font-size: 19px;
        font-weight: 800;
    }

    .favorite-remove {
        border: 0;
        color: #a33131;
        background: transparent;
        font: inherit;
        font-weight: 700;
        cursor: pointer;
    }

    .favorites-empty {
        grid-column: 1 / -1;
        padding: 38px 22px;
        border: 1px dashed #cbd9d3;
        border-radius: 16px;
        background: #fff;
        text-align: center;
    }

    @media (max-width: 900px) {
        .favorites-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 620px) {
        .favorites-grid {
            grid-template-columns: 1fr;
        }

        .favorites-heading {
            align-items: start;
            flex-direction: column;
        }

        .favorite-product .directory-photo {
            height: 190px;
        }
    }
</style>
