package com.lsevilla.employeefileservice.controller;

import java.util.List;

import org.springframework.lang.NonNull;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RestController;

import com.lsevilla.employeefileservice.model.EmployeeFileRecord;
import com.lsevilla.employeefileservice.response.ApiResponse;
import com.lsevilla.employeefileservice.service.EmployeeFileRecordService;

import jakarta.validation.Valid;

@RestController
@RequestMapping("/api/employee-file-records")
public class EmployeeFileRecordController {
    
    private final EmployeeFileRecordService service;

    public EmployeeFileRecordController(EmployeeFileRecordService service) {
        this.service = service;
    }

    @GetMapping("/user/{userId}")
    public ApiResponse<List<EmployeeFileRecord>> getRecordsByUserId(@PathVariable Long userId) {
        List<EmployeeFileRecord> records = service.getRecordsByUserId(userId);

        return new ApiResponse<>(
            "success",
            200,
            "Employee file records retrieved successfully",
            records
        );
    }

    @PostMapping
    public ApiResponse<EmployeeFileRecord> createRecord(@Valid @RequestBody @NonNull EmployeeFileRecord record) {
        EmployeeFileRecord savedRecord = service.createRecord(record);
        
        return new ApiResponse<>(
            "success",
            201,
            "Employee file record created successfully",
            savedRecord
        );
    }
}