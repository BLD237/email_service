import requests

requests.post(
 "http://localhost:9001/api/otp.php",
 json={
  "to":"muforbelmond20@gmail.com",
  "otp":"583201"
 }
)