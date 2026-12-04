use axum::{body::{to_bytes, Body}, http::{Request, StatusCode}};
use tower::ServiceExt;

#[tokio::test]
async fn text_endpoint_returns_expected_data() {
    let request = Request::builder().method("POST").uri("/analyze/text")
        .header("content-type", "application/json")
        .body(Body::from(r#"{"text":"rust rust laravel"}"#)).unwrap();
    let response = processor::router().oneshot(request).await.unwrap();
    assert_eq!(response.status(), StatusCode::OK);
    let bytes = to_bytes(response.into_body(), 1024 * 1024).await.unwrap();
    let result: serde_json::Value = serde_json::from_slice(&bytes).unwrap();
    assert_eq!(result["word_count"], 3);
    assert_eq!(result["top_words"][0]["count"], 2);
}

#[tokio::test]
async fn empty_dataset_is_rejected() {
    let request = Request::builder().method("POST").uri("/analyze/numbers")
        .header("content-type", "application/json")
        .body(Body::from(r#"{"numbers":[]}"#)).unwrap();
    let response = processor::router().oneshot(request).await.unwrap();
    assert_eq!(response.status(), StatusCode::UNPROCESSABLE_ENTITY);
}
